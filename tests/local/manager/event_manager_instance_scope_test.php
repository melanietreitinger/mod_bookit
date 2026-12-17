<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of MERCHANTABILITY or FITNESS
// FOR A PARTICULAR PURPOSE. See the GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License along with Moodle.
// If not, see <https://www.gnu.org/licenses/>.

/**
 * Tests for BookIt event instance scoping.
 *
 * @package     mod_bookit
 * @category    test
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Verifies that event reads are scoped to their owning activity instance.
 *
 * @covers \mod_bookit\local\manager\event_manager::get_events_in_timerange
 */
final class event_manager_instance_scope_test extends advanced_testcase {
    /**
     * Calendar reads do not expose events assigned to another BookIt activity.
     */
    public function test_calendar_reads_are_scoped_to_activity(): void {
        global $DB;

        $this->resetAfterTest();
        $this->setAdminUser();
        $course = $this->getDataGenerator()->create_course();
        $first = $this->getDataGenerator()->create_module('bookit', ['course' => $course->id]);
        $second = $this->getDataGenerator()->create_module('bookit', ['course' => $course->id]);
        $starttime = time() + HOURSECS;
        $endtime = $starttime + HOURSECS;

        $firsteventid = $DB->insert_record('bookit_event', (object)[
            'bookitid' => $first->id,
            'name' => 'First activity event',
            'starttime' => $starttime,
            'endtime' => $endtime,
            'bookingstatus' => 2,
            'usercreated' => 2,
            'usermodified' => 2,
            'timecreated' => time(),
            'timemodified' => time(),
        ]);
        $secondeventid = $DB->insert_record('bookit_event', (object)[
            'bookitid' => $second->id,
            'name' => 'Second activity event',
            'starttime' => $starttime,
            'endtime' => $endtime,
            'bookingstatus' => 2,
            'usercreated' => 2,
            'usermodified' => 2,
            'timecreated' => time(),
            'timemodified' => time(),
        ]);

        $from = date('Y-m-d H:i', $starttime - MINSECS);
        $to = date('Y-m-d H:i', $endtime + MINSECS);
        $firstevents = \mod_bookit\local\manager\event_manager::get_events_in_timerange($from, $to, $first->cmid);
        $secondevents = \mod_bookit\local\manager\event_manager::get_events_in_timerange($from, $to, $second->cmid);

        $this->assertSame([$firsteventid], array_column($firstevents, 'id'));
        $this->assertSame([$secondeventid], array_column($secondevents, 'id'));
    }
}
