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

/**
 * Tests for the checklist link in the booking form.
 *
 * @package     mod_bookit
 * @category    test
 * @copyright   2026 ssystems GmbH <oss@ssystems.de>
 * @author      Andreas Rosenthal
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_bookit\local\form;

use advanced_testcase;
use context_module;
use mod_bookit\form\edit_event_form;
use mod_bookit\local\install_helper;

/**
 * The booking form offers the checklist of an existing booking as its last element, and only to
 * users who may open that checklist.
 *
 * @covers \mod_bookit\form\edit_event_form::definition
 * @runTestsInSeparateProcesses
 */
final class edit_event_form_checklist_button_test extends advanced_testcase {
    /** @var string Marker of the checklist link in the rendered form. */
    private const LINK_MARKER = 'data-region="bookit-event-form-checklist"';

    /** @var context_module Context of the activity under test. */
    private context_module $context;

    /** @var int Id of the booking under test. */
    private int $eventid;

    /**
     * Create an activity with one room and one booking, and switch the checklist module on.
     *
     * @return void
     */
    protected function setUp(): void {
        global $DB;

        parent::setUp();
        $this->resetAfterTest(true);

        $course = $this->getDataGenerator()->create_course();
        $bookit = $this->getDataGenerator()->create_module('bookit', ['course' => $course->id]);
        $this->context = context_module::instance($bookit->cmid);
        \update_capabilities('mod_bookit');

        /** @var \mod_bookit_generator $generator */
        $generator = $this->getDataGenerator()->get_plugin_generator('mod_bookit');
        $roomid = $generator->create_room(['name' => 'Checklist link room', 'shortname' => 'CLR']);
        $generator->create_event([
            'name' => 'Checklist link booking',
            'institution' => 1,
            'roomid' => $roomid,
            'startdate' => '+14 days 09:00:00',
            'enddate' => '+14 days 11:00:00',
            'bookingstatus' => 1,
        ]);
        $events = $DB->get_records('bookit_event', null, 'id DESC', 'id', 0, 1);
        $this->eventid = (int)reset($events)->id;

        set_config(install_helper::CONFIG_CHECKLIST_ENABLED, 1, 'mod_bookit');
    }

    /**
     * Create a user who is enrolled in the course and holds the given capabilities in the activity.
     *
     * @param string[] $capabilities
     * @return int User id.
     */
    private function create_user_with_capabilities(array $capabilities): int {
        $user = $this->getDataGenerator()->create_user();
        $roleid = \create_role('Checklist link role ' . $user->id, 'checklistlink' . $user->id, '');
        foreach ($capabilities as $capability) {
            \assign_capability($capability, CAP_ALLOW, $roleid, $this->context->id, true);
        }
        $this->getDataGenerator()->enrol_user($user->id, $this->context->get_course_context()->instanceid, $roleid);
        \accesslib_clear_all_caches_for_unit_testing();

        return (int)$user->id;
    }

    /**
     * Render the booking form the way the dialogue requests it.
     *
     * @param int $userid
     * @param int|null $eventid Null renders the form for a new booking.
     * @return string
     */
    private function render_form(int $userid, ?int $eventid): string {
        $this->setUser($userid);

        $formdata = ['cmid' => $this->context->instanceid];
        if ($eventid !== null) {
            $formdata['id'] = $eventid;
        }

        $form = new edit_event_form(null, null, 'post', '', [], true, $formdata, true);
        $form->set_data_for_dynamic_submission();

        return $form->render();
    }

    /**
     * Users who may open the checklist get exactly one link, placed after every form field.
     *
     * @return void
     */
    public function test_existing_booking_ends_with_the_checklist_link(): void {
        $userid = $this->create_user_with_capabilities(['mod/bookit:view', 'mod/bookit:viewalldetailsofevent']);

        $html = $this->render_form($userid, $this->eventid);

        $this->assertSame(1, substr_count($html, self::LINK_MARKER));
        $this->assertStringContainsString('eventid=' . $this->eventid, $html);
        $this->assertStringContainsString('/mod/bookit/view/event_checklist_view.php', $html);

        // No form row may follow the link: it has to sit at the very end of the form.
        $position = strpos($html, self::LINK_MARKER);
        $this->assertGreaterThan(strrpos($html, 'id="fitem_'), $position);
        $this->assertStringNotContainsString('checklist_action', $html);
    }

    /**
     * Rendering the form requests the script that moves the link next to the action buttons, also
     * when the form is sent again after a failed validation.
     *
     * @return void
     */
    public function test_rendering_requests_the_script_for_the_action_button_row(): void {
        global $PAGE;

        $userid = $this->create_user_with_capabilities(['mod/bookit:view', 'mod/bookit:viewalldetailsofevent']);
        $this->setUser($userid);

        $formdata = [
            'cmid' => $this->context->instanceid,
            'id' => $this->eventid,
            'sesskey' => sesskey(),
            '_qf__mod_bookit_form_edit_event_form' => 1,
        ];
        $_POST['sesskey'] = $formdata['sesskey'];
        $form = new edit_event_form(null, null, 'post', '', [], true, $formdata, true);
        $form->set_data_for_dynamic_submission();
        // Same order as the dialogue: validate first, then collect the scripts of the rendered form.
        $form->is_validated();

        $PAGE->start_collecting_javascript_requirements();
        $html = $form->render();
        $scripts = $PAGE->requires->get_end_code();

        $this->assertSame(1, substr_count($html, self::LINK_MARKER));
        $this->assertStringContainsString('mod_bookit/event_form_checklist_button', $scripts);
    }

    /**
     * A new booking has no checklist yet, so the form offers no link.
     *
     * @return void
     */
    public function test_new_booking_has_no_checklist_link(): void {
        $userid = $this->create_user_with_capabilities([
            'mod/bookit:view',
            'mod/bookit:addevent',
            'mod/bookit:viewalldetailsofevent',
        ]);

        $html = $this->render_form($userid, null);

        $this->assertStringNotContainsString(self::LINK_MARKER, $html);
    }

    /**
     * Users who may not open the checklist of the booking do not receive the link at all.
     *
     * @return void
     */
    public function test_user_without_checklist_access_gets_no_link(): void {
        // Editing rights open the form, but they do not include the checklist of someone else's booking.
        $userid = $this->create_user_with_capabilities(['mod/bookit:view', 'mod/bookit:editevent']);

        $html = $this->render_form($userid, $this->eventid);

        $this->assertStringContainsString('name="name"', $html);

        $this->assertStringNotContainsString(self::LINK_MARKER, $html);
    }

    /**
     * With the checklist module switched off the form offers no link.
     *
     * @return void
     */
    public function test_disabled_checklist_module_hides_the_link(): void {
        $userid = $this->create_user_with_capabilities(['mod/bookit:view', 'mod/bookit:viewalldetailsofevent']);
        set_config(install_helper::CONFIG_CHECKLIST_ENABLED, 0, 'mod_bookit');

        $html = $this->render_form($userid, $this->eventid);

        $this->assertStringNotContainsString(self::LINK_MARKER, $html);
    }
}
