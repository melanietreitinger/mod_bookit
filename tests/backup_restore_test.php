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
