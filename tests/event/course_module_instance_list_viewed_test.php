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
 * Tests for the course module instance list viewed event.
 *
 * @package     mod_bookit
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Tests for the course module instance list viewed event.
 *
 * @covers \mod_bookit\event\course_module_instance_list_viewed
 */
final class course_module_instance_list_viewed_test extends advanced_testcase {
    /**
     * The event uses the course context and snapshots its course.
     */
    public function test_create_from_course(): void {
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();

        $event = \mod_bookit\event\course_module_instance_list_viewed::create_from_course($course);

        $this->assertEquals(\context_course::instance($course->id), $event->get_context());
        $this->assertEquals($course, $event->get_record_snapshot('course', $course->id));
    }
}
