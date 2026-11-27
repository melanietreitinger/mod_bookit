<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

namespace mod_bookit\external;

use advanced_testcase;
use context_module;
use mod_bookit\local\entity\resource\bookit_resource_status;
use mod_bookit\local\install_helper;
use mod_bookit\local\manager\event_access_manager;
use mod_bookit\local\manager\event_manager;
use mod_bookit\local\manager\event_resource_manager;

/**
 * Regression tests for resource-status updates during governed-read rollout.
 *
 * @covers \mod_bookit\external\update_event_resource_status
 * @package mod_bookit
 * @copyright 2026 ssystems GmbH <oss@ssystems.de>
 * @license https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class update_event_resource_status_test extends advanced_testcase {
    /**
     * Resource-status updates must coexist with governed overview reads.
     *
     * @runInSeparateProcess
     * @return void
     */
    public function test_execute_updates_resource_status_without_breaking_governed_reads(): void {
        global $DB;

        $this->resetAfterTest(true);
        $this->setAdminUser();
        set_config(install_helper::CONFIG_RESOURCES_ENABLED, 1, 'mod_bookit');

        $course = $this->getDataGenerator()->create_course();
        $bookit = $this->getDataGenerator()->create_module('bookit', ['course' => $course->id, 'name' => 'Resource command']);
        $context = context_module::instance($bookit->cmid);
        $generator = $this->getDataGenerator()->get_plugin_generator('mod_bookit');
        $roomid = $generator->create_room([
            'name' => 'Resource room',
            'shortname' => 'RR-1',
        ]);
        $categoryid = $generator->create_resource_category([
            'name' => 'Equipment',
        ]);
        $resourceid = $generator->create_resource([
            'name' => 'Projector',
            'category_name' => 'Equipment',
            'rooms' => 'Resource room',
            'amount' => 1,
        ]);

        $eventid = (int)$DB->insert_record('bookit_event', (object)[
            'name' => 'Resource workflow event',
            'semester' => 20261,
            'institutionid' => 1,
            'starttime' => strtotime('2026-05-20 09:00:00'),
            'endtime' => strtotime('2026-05-20 11:00:00'),
            'duration' => 120,
            'roomid' => $roomid,
            'participantsamount' => 12,
            'compensationfordisadvantages' => '',
            'bookingstatus' => event_access_manager::BOOKINGSTATUS_CONFIRMED,
            'personinchargeid' => 0,
            'otherexaminers' => '',
            'coursetemplate' => null,
            'notes' => '',
            'internalnotes' => '',
            'supportpersons' => '',
            'extratimebefore' => 0,
            'extratimeafter' => 0,
            'refcourseid' => null,
            'usercreated' => 0,
            'usermodified' => get_admin()->id,
            'timecreated' => time(),
            'timemodified' => time(),
        ]);
        $this->assertGreaterThan(0, $categoryid);
        event_resource_manager::add_resource_to_event($eventid, $resourceid, 1, get_admin()->id);

        $governedbefore = event_manager::get_governed_calendar_events(
            $context,
            (int)get_admin()->id,
            '2026-05-20 00:00',
            '2026-05-20 23:59',
            []
        );
        $this->assertCount(1, $governedbefore);
        $this->assertSame($eventid, (int)$governedbefore[0]['id']);

        $response = update_event_resource_status::execute(
            $bookit->cmid,
            $eventid,
            $resourceid,
            bookit_resource_status::CONFIRMED->value
        );

        $this->assertSame(bookit_resource_status::CONFIRMED->value, $response['status']);

        $record = $DB->get_record('bookit_event_resource', [
            'eventid' => $eventid,
            'resourceid' => $resourceid,
        ], 'status', MUST_EXIST);
        $this->assertSame(bookit_resource_status::CONFIRMED->value, $record->status);

        $governedafter = event_manager::get_governed_calendar_events(
            $context,
            (int)get_admin()->id,
            '2026-05-20 00:00',
            '2026-05-20 23:59',
            []
        );
        $this->assertCount(1, $governedafter);
        $this->assertSame($eventid, (int)$governedafter[0]['id']);
    }

    /**
     * Same status save must not send resource status-change notifications.
     *
     * @runInSeparateProcess
     * @return void
     */
    public function test_execute_same_status_sends_no_notification(): void {
        global $DB;

        $this->resetAfterTest(true);
        $this->setAdminUser();
        set_config(install_helper::CONFIG_RESOURCES_ENABLED, 1, 'mod_bookit');
        message_update_providers('mod_bookit');

        $course = $this->getDataGenerator()->create_course();
        $bookit = $this->getDataGenerator()->create_module('bookit', ['course' => $course->id, 'name' => 'Notify skip']);
        $generator = $this->getDataGenerator()->get_plugin_generator('mod_bookit');
        $roomid = $generator->create_room([
            'name' => 'Notify room',
            'shortname' => 'NR-1',
        ]);
        $generator->create_resource_category(['name' => 'Equipment']);
        $resourceid = $generator->create_resource([
            'name' => 'Camera',
            'category_name' => 'Equipment',
            'rooms' => 'Notify room',
            'amount' => 1,
        ]);
        $booker = $this->getDataGenerator()->create_user();

        $eventid = (int)$DB->insert_record('bookit_event', (object)[
            'name' => 'Notify skip event',
            'semester' => 20261,
            'institutionid' => 1,
            'starttime' => strtotime('2026-05-20 09:00:00'),
            'endtime' => strtotime('2026-05-20 11:00:00'),
            'duration' => 120,
            'roomid' => $roomid,
            'participantsamount' => 12,
            'compensationfordisadvantages' => '',
            'bookingstatus' => event_access_manager::BOOKINGSTATUS_CONFIRMED,
            'personinchargeid' => 0,
            'otherexaminers' => '',
            'coursetemplate' => null,
            'notes' => '',
            'internalnotes' => '',
            'supportpersons' => '',
            'extratimebefore' => 0,
            'extratimeafter' => 0,
            'refcourseid' => null,
            'usercreated' => $booker->id,
            'usermodified' => get_admin()->id,
            'timecreated' => time(),
            'timemodified' => time(),
        ]);
        event_resource_manager::add_resource_to_event(
            $eventid,
            $resourceid,
            1,
            get_admin()->id,
            bookit_resource_status::CONFIRMED
        );

        $sink = $this->redirectMessages();
        $response = update_event_resource_status::execute(
            $bookit->cmid,
            $eventid,
            $resourceid,
            bookit_resource_status::CONFIRMED->value
        );
        $messages = $sink->get_messages();
        $sink->close();

        $this->assertSame(bookit_resource_status::CONFIRMED->value, $response['status']);
        $this->assertCount(0, $messages);
    }

    /**
     * Create an activity and a booking by the given user with one requested resource.
     *
     * @param int $bookerid Booking person
     * @param bookit_resource_status $status Initial resource status
     * @return int[] Course module ID, event ID, resource ID
     */
    private function create_booking_with_resource(
        int $bookerid,
        bookit_resource_status $status = bookit_resource_status::REQUESTED
    ): array {
        global $DB;

        set_config(install_helper::CONFIG_RESOURCES_ENABLED, 1, 'mod_bookit');
        message_update_providers('mod_bookit');

        $course = $this->getDataGenerator()->create_course();
        $bookit = $this->getDataGenerator()->create_module('bookit', ['course' => $course->id, 'name' => 'Status notes']);
        $generator = $this->getDataGenerator()->get_plugin_generator('mod_bookit');
        $roomid = $generator->create_room(['name' => 'Note room', 'shortname' => 'NO-1']);
        $generator->create_resource_category(['name' => 'Equipment']);
        $resourceid = $generator->create_resource([
            'name' => 'Visualizer',
            'category_name' => 'Equipment',
            'rooms' => 'Note room',
            'amount' => 1,
        ]);

        $eventid = (int)$DB->insert_record('bookit_event', (object)[
            'name' => 'Status note event',
            'semester' => 20261,
            'institutionid' => 1,
            'starttime' => strtotime('2026-05-20 09:00:00'),
            'endtime' => strtotime('2026-05-20 11:00:00'),
            'duration' => 120,
            'roomid' => $roomid,
            'participantsamount' => 12,
            'compensationfordisadvantages' => '',
            'bookingstatus' => event_access_manager::BOOKINGSTATUS_IN_PROGRESS,
            'personinchargeid' => 0,
            'otherexaminers' => '',
            'coursetemplate' => null,
            'notes' => '',
            'internalnotes' => '',
            'supportpersons' => '',
            'extratimebefore' => 0,
            'extratimeafter' => 0,
            'refcourseid' => null,
            'usercreated' => $bookerid,
            'usermodified' => get_admin()->id,
            'timecreated' => time(),
            'timemodified' => time(),
        ]);
        event_resource_manager::add_resource_to_event($eventid, $resourceid, 1, get_admin()->id, $status);

        return [(int)$bookit->cmid, $eventid, (int)$resourceid];
    }

    /**
     * Rejecting a resource with a reason through the web service delivers one message
     * with resource, status and reason to the booking person.
     *
     * @runInSeparateProcess
     * @return void
     */
    public function test_execute_status_change_with_reason_notifies_booking_person(): void {
        global $DB;

        $this->resetAfterTest(true);
        $this->setAdminUser();
        $booker = $this->getDataGenerator()->create_user();
        [$cmid, $eventid, $resourceid] = $this->create_booking_with_resource((int)$booker->id);

        $sink = $this->redirectMessages();
        $response = \core_external\external_api::clean_returnvalue(
            update_event_resource_status::execute_returns(),
            update_event_resource_status::execute(
                $cmid,
                $eventid,
                $resourceid,
                bookit_resource_status::REJECTED->value,
                ' Reserved for maintenance '
            )
        );
        $messages = $sink->get_messages();
        $sink->close();

        $this->assertSame(bookit_resource_status::REJECTED->value, $response['status']);
        $this->assertSame('Reserved for maintenance', $response['note']);
        $this->assertSame('Reserved for maintenance', $DB->get_field(
            'bookit_event_resource',
            'statusnote',
            ['eventid' => $eventid, 'resourceid' => $resourceid]
        ));

        $this->assertCount(1, $messages);
        $message = reset($messages);
        $this->assertEquals($booker->id, $message->useridto);
        $this->assertSame('mod_bookit', $message->component);
        $this->assertSame('bookit_resource_status_changed', $message->eventtype);
        $this->assertStringContainsString('Status note event', $message->subject);
        $this->assertStringContainsString('Visualizer', $message->fullmessage);
        $this->assertStringContainsString(
            event_manager::get_resource_status_label(bookit_resource_status::REJECTED->value),
            $message->fullmessage
        );
        $this->assertStringContainsString(
            get_string('resources:statusnote_rejected', 'mod_bookit') . ': Reserved for maintenance',
            $message->fullmessage
        );
    }

    /**
     * A plain status change still notifies, and saving the note afterwards notifies with the note.
     * Saving the same note again or clearing it sends nothing.
     *
     * @runInSeparateProcess
     * @return void
     */
    public function test_execute_note_only_change_notifies_once(): void {
        $this->resetAfterTest(true);
        $this->setAdminUser();
        $booker = $this->getDataGenerator()->create_user();
        [$cmid, $eventid, $resourceid] = $this->create_booking_with_resource((int)$booker->id);
        $inprogress = bookit_resource_status::INPROGRESS->value;

        $sink = $this->redirectMessages();
        update_event_resource_status::execute($cmid, $eventid, $resourceid, $inprogress);
        $this->assertCount(1, $sink->get_messages());
        $sink->clear();

        update_event_resource_status::execute($cmid, $eventid, $resourceid, $inprogress, 'Ordered, arrives on Monday');
        $messages = $sink->get_messages();
        $this->assertCount(1, $messages);
        $this->assertStringContainsString(
            get_string('resources:statusnote_inprogress', 'mod_bookit') . ': Ordered, arrives on Monday',
            reset($messages)->fullmessage
        );
        $sink->clear();

        update_event_resource_status::execute($cmid, $eventid, $resourceid, $inprogress, 'Ordered, arrives on Monday');
        $response = update_event_resource_status::execute($cmid, $eventid, $resourceid, $inprogress, '');
        $this->assertSame('', $response['note']);
        $this->assertCount(0, $sink->get_messages());
        $sink->close();
    }

    /**
     * With notifications switched off the reason is stored but no message is sent.
     *
     * @runInSeparateProcess
     * @return void
     */
    public function test_execute_reason_stored_without_notification_when_disabled(): void {
        global $DB;

        $this->resetAfterTest(true);
        $this->setAdminUser();
        $booker = $this->getDataGenerator()->create_user();
        [$cmid, $eventid, $resourceid] = $this->create_booking_with_resource((int)$booker->id);
        set_config(install_helper::CONFIG_RESOURCESTATUS_NOTIFICATIONS_ENABLED, 0, 'mod_bookit');

        $sink = $this->redirectMessages();
        update_event_resource_status::execute($cmid, $eventid, $resourceid, bookit_resource_status::REJECTED->value, 'Defect');
        $this->assertCount(0, $sink->get_messages());
        $sink->close();

        $this->assertSame('Defect', $DB->get_field(
            'bookit_event_resource',
            'statusnote',
            ['eventid' => $eventid, 'resourceid' => $resourceid]
        ));
    }

    /**
     * Markup in the note is refused by the parameter check; nothing is stored or sent.
     *
     * @runInSeparateProcess
     * @return void
     */
    public function test_execute_refuses_markup_in_note(): void {
        global $DB;

        $this->resetAfterTest(true);
        $this->setAdminUser();
        $booker = $this->getDataGenerator()->create_user();
        [$cmid, $eventid, $resourceid] = $this->create_booking_with_resource((int)$booker->id);

        $sink = $this->redirectMessages();
        try {
            update_event_resource_status::execute(
                $cmid,
                $eventid,
                $resourceid,
                bookit_resource_status::REJECTED->value,
                'Reserved for <script>alert(1)</script>'
            );
            $this->fail('Expected the parameter check to refuse markup.');
        } catch (\invalid_parameter_exception $e) {
            $this->assertStringContainsString('note', $e->debuginfo);
        }
        $this->assertCount(0, $sink->get_messages());
        $sink->close();

        $record = $DB->get_record('bookit_event_resource', ['eventid' => $eventid, 'resourceid' => $resourceid]);
        $this->assertSame(bookit_resource_status::REQUESTED->value, $record->status);
        $this->assertNull($record->statusnote);
    }

    /**
     * A note sent for a status without a text field is dropped; the status is still saved.
     *
     * @runInSeparateProcess
     * @return void
     */
    public function test_execute_discards_note_for_confirmed(): void {
        global $DB;

        $this->resetAfterTest(true);
        $this->setAdminUser();
        $booker = $this->getDataGenerator()->create_user();
        [$cmid, $eventid, $resourceid] = $this->create_booking_with_resource((int)$booker->id);

        $response = update_event_resource_status::execute(
            $cmid,
            $eventid,
            $resourceid,
            bookit_resource_status::CONFIRMED->value,
            'Not kept'
        );

        $this->assertSame('', $response['note']);
        $record = $DB->get_record('bookit_event_resource', ['eventid' => $eventid, 'resourceid' => $resourceid]);
        $this->assertSame(bookit_resource_status::CONFIRMED->value, $record->status);
        $this->assertNull($record->statusnote);
    }

    /**
     * The booking person cannot set a status or a note; nothing is stored and nobody is notified.
     *
     * @runInSeparateProcess
     * @return void
     */
    public function test_execute_requires_capability_for_note(): void {
        global $DB;

        $this->resetAfterTest(true);
        $booker = $this->getDataGenerator()->create_user();
        [$cmid, $eventid, $resourceid] = $this->create_booking_with_resource((int)$booker->id);
        $courseid = (int)$DB->get_field('course_modules', 'course', ['id' => $cmid]);
        $this->getDataGenerator()->enrol_user($booker->id, $courseid, 'student');
        // The booking person may open the activity but lacks the right to manage resource statuses.
        $studentroleid = (int)$DB->get_field('role', 'id', ['shortname' => 'student'], MUST_EXIST);
        $context = context_module::instance($cmid);
        assign_capability('mod/bookit:view', CAP_ALLOW, $studentroleid, $context->id, true);
        assign_capability('mod/bookit:managebasics', CAP_PROHIBIT, $studentroleid, $context->id, true);
        $this->setUser($booker);

        $sink = $this->redirectMessages();
        try {
            update_event_resource_status::execute(
                $cmid,
                $eventid,
                $resourceid,
                bookit_resource_status::REJECTED->value,
                'Self-made reason'
            );
            $this->fail('Expected a capability error.');
        } catch (\required_capability_exception $e) {
            $this->assertSame('nopermissions', $e->errorcode);
        }
        $this->assertCount(0, $sink->get_messages());
        $sink->close();

        $record = $DB->get_record('bookit_event_resource', ['eventid' => $eventid, 'resourceid' => $resourceid]);
        $this->assertSame(bookit_resource_status::REQUESTED->value, $record->status);
        $this->assertNull($record->statusnote);
    }

    /**
     * A too long note is rejected by the web service and nothing is stored or sent.
     *
     * @runInSeparateProcess
     * @return void
     */
    public function test_execute_rejects_too_long_note(): void {
        global $DB;

        $this->resetAfterTest(true);
        $this->setAdminUser();
        $booker = $this->getDataGenerator()->create_user();
        [$cmid, $eventid, $resourceid] = $this->create_booking_with_resource((int)$booker->id);

        $sink = $this->redirectMessages();
        try {
            update_event_resource_status::execute(
                $cmid,
                $eventid,
                $resourceid,
                bookit_resource_status::REJECTED->value,
                str_repeat('x', event_resource_manager::STATUSNOTE_MAXLENGTH + 1)
            );
            $this->fail('Expected the note to be rejected.');
        } catch (\moodle_exception $e) {
            $this->assertSame('resources:statusnote_too_long', $e->errorcode);
        }
        $this->assertCount(0, $sink->get_messages());
        $sink->close();

        $record = $DB->get_record('bookit_event_resource', ['eventid' => $eventid, 'resourceid' => $resourceid]);
        $this->assertSame(bookit_resource_status::REQUESTED->value, $record->status);
        $this->assertNull($record->statusnote);
    }
}
