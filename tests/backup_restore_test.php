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
 * Backup and restore tests for mod_bookit.
 *
 * @package     mod_bookit
 * @category    test
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->libdir . '/phpunit/classes/restore_date_testcase.php');

/**
 * Tests for backing up and restoring BookIt activities.
 *
 * @covers \backup_bookit_activity_structure_step
 * @covers \restore_bookit_activity_structure_step
 * @covers \backup_bookit_activity_task
 * @covers \restore_bookit_activity_task
 */
final class backup_restore_test extends restore_date_testcase {
    /**
     * The activity settings, intro links, and intro files survive backup and restore.
     */
    public function test_backup_and_restore_activity(): void {
        global $DB;

        [$course, $bookit] = $this->create_course_and_module('bookit', ['name' => 'BookIt backup test']);
        $intro = html_writer::link(
            new moodle_url('/mod/bookit/view.php', ['id' => $bookit->cmid]),
            'BookIt activity'
        ) . ' ' . html_writer::link(
            new moodle_url('/mod/bookit/index.php', ['id' => $course->id]),
            'BookIt course list'
        );
        $DB->set_field('bookit', 'intro', $intro, ['id' => $bookit->id]);
        $DB->set_field('bookit', 'introformat', FORMAT_HTML, ['id' => $bookit->id]);

        $eventid = $DB->insert_record('bookit_event', (object)[
            'bookitid' => $bookit->id,
            'name' => 'Event owned by BookIt activity',
            'starttime' => time() + HOURSECS,
            'endtime' => time() + 2 * HOURSECS,
            'bookingstatus' => 0,
            'usercreated' => 2,
            'usermodified' => 2,
            'timecreated' => time(),
            'timemodified' => time(),
        ]);
        $customfieldcategory = $this->getDataGenerator()->create_custom_field_category([
            'component' => 'mod_bookit',
            'area' => 'event',
        ]);
        $customfield = $this->getDataGenerator()->create_custom_field([
            'categoryid' => $customfieldcategory->get('id'),
            'type' => 'text',
            'shortname' => 'backuptext',
            'name' => 'Backup text',
        ]);
        $customfielddata = \core_customfield\api::get_instance_fields_data(
            [$customfield],
            $eventid
        );
        $customfieldrecord = reset($customfielddata);
        $customfieldrecord->set($customfieldrecord->datafield(), 'Event custom field value');
        $customfieldrecord->set('value', 'Event custom field value');
        $customfieldrecord->set('contextid', context_system::instance()->id);
        $customfieldrecord->save();
        $backupcustomfields = \mod_bookit\customfield\event_handler::create()->get_instance_data_for_backup($eventid);
        $this->assertSame('Event custom field value', $backupcustomfields[0]['value']);

        $plugingenerator = $this->getDataGenerator()->get_plugin_generator('mod_bookit');
        $plugingenerator->create_resource_category(['name' => 'Shared backup category']);
        $resourceid = $plugingenerator->create_resource([
            'name' => 'Shared backup resource',
            'category_name' => 'Shared backup category',
        ]);
        $DB->insert_record('bookit_event_resource', (object)[
            'eventid' => $eventid,
            'resourceid' => $resourceid,
            'amount' => 1,
            'status' => 'requested',
            'usermodified' => 2,
            'timecreated' => time(),
            'timemodified' => time(),
        ]);
        $masterid = $DB->insert_record('bookit_checklist_master', (object)[
            'name' => 'Shared backup checklist',
            'isdefault' => 0,
            'usermodified' => 2,
            'timecreated' => time(),
            'timemodified' => time(),
        ]);
        $checklistitemid = $DB->insert_record('bookit_checklist_item', (object)[
            'masterid' => $masterid,
            'title' => 'Shared checklist item',
            'itemtype' => 1,
            'isrequired' => 0,
            'state' => 0,
            'usermodified' => 2,
            'timecreated' => time(),
            'timemodified' => time(),
        ]);
        $DB->insert_record('bookit_event_checklist_state', (object)[
            'eventid' => $eventid,
            'checklistitemid' => $checklistitemid,
            'userid' => 2,
            'done' => 1,
            'usermodified' => 2,
            'timecreated' => time(),
            'timemodified' => time(),
        ]);
        $DB->insert_record('bookit_event_history', (object)[
            'eventid' => $eventid,
            'action' => 'created',
            'recoverymarker' => 0,
            'usermodified' => 2,
            'timecreated' => time(),
        ]);

        $originalcontext = context_module::instance($bookit->cmid);
        get_file_storage()->create_file_from_string([
            'contextid' => $originalcontext->id,
            'component' => 'mod_bookit',
            'filearea' => 'intro',
            'itemid' => 0,
            'filepath' => '/',
            'filename' => 'intro.txt',
        ], 'BookIt intro file');

        $newcourseid = $this->backup_and_restore($course);
        $restored = $DB->get_record('bookit', ['course' => $newcourseid], '*', MUST_EXIST);
        $restoredcm = get_coursemodule_from_instance('bookit', $restored->id, $newcourseid, false, MUST_EXIST);

        $this->assertSame('BookIt backup test', $restored->name);
        $this->assertSame((int)FORMAT_HTML, (int)$restored->introformat);
        $this->assertStringContainsString('/mod/bookit/view.php?id=' . $restoredcm->id, $restored->intro);
        $this->assertStringContainsString('/mod/bookit/index.php?id=' . $newcourseid, $restored->intro);
        $this->assertNotSame($bookit->cmid, $restoredcm->id);

        $restoredevent = $DB->get_record('bookit_event', ['bookitid' => $restored->id], '*', MUST_EXIST);
        $this->assertSame('Event owned by BookIt activity', $restoredevent->name);
        $this->assertSame((int)$restored->id, (int)$restoredevent->bookitid);
        $this->assertSame('Event custom field value', $DB->get_field('customfield_data', 'charvalue', [
            'instanceid' => $restoredevent->id,
            'fieldid' => $customfield->get('id'),
        ]));
        $this->assertTrue($DB->record_exists('bookit_event_history', [
            'eventid' => $restoredevent->id,
            'action' => 'created',
        ]));
        $this->assertTrue($DB->record_exists('bookit_event_resource', [
            'eventid' => $restoredevent->id,
            'resourceid' => $resourceid,
        ]));
        $this->assertTrue($DB->record_exists('bookit_event_checklist_state', [
            'eventid' => $restoredevent->id,
            'checklistitemid' => $checklistitemid,
            'done' => 1,
        ]));

        $restoredcontext = context_module::instance($restoredcm->id);
        $this->assertTrue(get_file_storage()->file_exists(
            $restoredcontext->id,
            'mod_bookit',
            'intro',
            0,
            '/',
            'intro.txt'
        ));
    }
}
