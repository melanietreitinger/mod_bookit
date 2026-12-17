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
 * The mod_bookit instance list viewed event.
 *
 * @package     mod_bookit
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_bookit\event;

defined('MOODLE_INTERNAL') || die();

/**
 * Event for viewing the list of BookIt instances in a course.
 */
class course_module_instance_list_viewed extends \core\event\course_module_instance_list_viewed {
    /**
     * Create the event from a course record.
     *
     * @param \stdClass $course
     * @return self
     */
    public static function create_from_course(\stdClass $course): self {
        $event = self::create([
            'context' => \context_course::instance($course->id),
        ]);
        $event->add_record_snapshot('course', $course);

        return $event;
    }
}
