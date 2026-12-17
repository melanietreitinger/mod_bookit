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
 * External API for deleting a blocker.
 *
 * @package     mod_bookit
 * @copyright   2025 Justus Dieckmann
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_bookit\external;

use core_external\external_api;
use core_external\external_function_parameters;
use core_external\external_multiple_structure;
use core_external\external_single_structure;
use core_external\external_value;
use DateTime;
use mod_bookit\local\bool_timeline;
use mod_bookit\local\manager\event_access_manager;
use mod_bookit\local\manager\event_manager;
use mod_bookit\local\manager\weekplan_manager;
use mod_bookit\local\persistent\blocker;
use mod_bookit\local\persistent\room;
use mod_bookit\local\persistent\weekplan_room;

defined('MOODLE_INTERNAL') || die;

require_once($CFG->libdir . "/externallib.php");

/**
 * External API for getting possible slots.
 *
 * @package     mod_bookit
 * @copyright   2025 Justus Dieckmann
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
// phpcs:disable moodle.Commenting.ValidTags.Invalid,moodle.Commenting.DocblockDescription.Missing
/**
 * @SuppressWarnings(PHPMD)
 */
class get_possible_starttimes extends external_api {
// phpcs:enable moodle.Commenting.ValidTags.Invalid,moodle.Commenting.DocblockDescription.Missing
    /**
     * Check whether a booking start timestamp lies in the past.
     *
     * @param int $timestamp
     * @param int|null $referencetime
     * @return bool
     */
    public static function is_starttime_in_past(int $timestamp, ?int $referencetime = null): bool {
        $referencetime ??= time();
        return $timestamp < $referencetime;
    }

    /**
     * Description for get_possible_slots parameters.
     *
     * @return external_function_parameters
     */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
                'cmid' => new external_value(PARAM_INT),
                'year' => new external_value(PARAM_INT),
                'month' => new external_value(PARAM_INT),
                'day' => new external_value(PARAM_INT),
                'duration' => new external_value(PARAM_INT),
                'roomid' => new external_value(PARAM_INT),
                'excepteventid' => new external_value(
                    PARAM_INT,
                    'Optionally, an eventid to exclude from blocking events',
                    VALUE_DEFAULT,
                    null
                ),
                'currentstarttime' => new external_value(
                    PARAM_INT,
                    'Currently selected start time',
                    VALUE_DEFAULT,
                    0
                ),
                'extratimebefore' => new external_value(
                    PARAM_INT,
                    'Submitted extra time before',
                    VALUE_DEFAULT,
                    -1
                ),
                'extratimeafter' => new external_value(
                    PARAM_INT,
                    'Submitted extra time after',
                    VALUE_DEFAULT,
                    -1
                ),
        ]);
    }

    /**
     * Returns the timeproperties of all events that lay in the specified time frame in the specified room.
     * @param int $starttime
     * @param int $endtime
     * @param room $room
     * @param int|null $excepteventid Optionally, an eventid to exclude from the blocking events.
     * @return object[]
     */
    private static function get_blocking_events_in_range(int $starttime, int $endtime, room $room, ?int $excepteventid = null) {
        global $DB;

        if ($room->get('preventoverlap') === room::OVERLAPPING_ALLOW_ALL) {
            return [];
        }

        $sqlconditions = ['TRUE'];
        $params = [];

        if ($room->get('preventoverlap') === room::OVERLAPPING_ALLOW_NON_CONFIRMED) {
            $blockingstatuses = [2];
            [$sqlpart, $params] = $DB->get_in_or_equal($blockingstatuses, SQL_PARAMS_NAMED);
            $sqlconditions[] = "e.bookingstatus $sqlpart";
        } else {
            // Room is in room::OVERLAPPING_ALLOW_NONE mode (#242): cancelled and rejected requests free their slot.
            [$sqlpart, $params] = $DB->get_in_or_equal(
                [event_access_manager::BOOKINGSTATUS_CANCELED, event_access_manager::BOOKINGSTATUS_REJECTED],
                SQL_PARAMS_NAMED,
                'param',
                false
            );
            $sqlconditions[] = "e.bookingstatus $sqlpart";
        }
        if ($excepteventid) {
            $sqlconditions[] = 'e.id != :excepteventid';
            $params['excepteventid'] = $excepteventid;
        }

        $params['starttime'] = $starttime;
        $params['endtime'] = $endtime;
        $params['roomid'] = $room->get('id');

        $sql = join(' AND ', $sqlconditions);
        return $DB->get_records_sql("SELECT e.id, e.starttime, e.endtime, e.extratimebefore, e.extratimeafter
        FROM {bookit_event} e
        WHERE e.starttime <= :endtime AND e.endtime >= :starttime AND e.roomid = :roomid
            AND $sql
        ", $params);
    }

    /**
     * Lists all possible starttimes for that day, duration and room.
     *
     * @param DateTime $date
     * @param int $duration
     * @param int $roomid
     * @param ?int $excepteventid Optionally, an eventid to exclude from blocking events.
     * @param bool $allowpast
     * @return array Pair of (associative array of [Timestamp => Time string])
     * and optional integer in case of no starttimes. 1 Means there is no weekplan assigned to that day.
     */
    public static function list_possible_starttimes(
        DateTime $date,
        int $duration,
        int $roomid,
        ?int $excepteventid = null,
        bool $allowpast = false
    ): array {
        $room = room::get_record(['id' => $roomid], MUST_EXIST);

        $extratimebefore = $room->get('extratimebefore') ?? get_config('mod_bookit', 'extratimebefore');
        $extratimeafter = $room->get('extratimeafter') ?? get_config('mod_bookit', 'extratimeafter');
        $timestamp = $date->getTimestamp();

        $weekplanid = weekplan_room::get_applicable_weekplanid($timestamp, $roomid);
        if (!$weekplanid || !$room->get('active')) {
            return [[], 1];
        }

        // String 'N' gets 1 for Monday through 7 for Sunday.
        $weekday = (int) $date->format('N') - 1;
        $weekstarttime = $timestamp - weekplan_manager::SECONDS_PER_DAY * $weekday;
        $dayendtime = $timestamp + weekplan_manager::SECONDS_PER_DAY;
        $slots = weekplan_manager::get_weekplanslots_for_weekday($weekplanid, $weekday);
        $blockers = blocker::get_blockers_for_room($roomid, $timestamp, $dayendtime);
        $blockingevents = self::get_blocking_events_in_range($timestamp, $dayendtime, $room, $excepteventid);
        $timeline = new bool_timeline(false);

        foreach ($slots as $slot) {
            $slot->starttime = event_manager::place_weekly_time_into_week($slot->starttime, $weekstarttime);
            $slot->endtime = event_manager::place_weekly_time_into_week($slot->endtime, $weekstarttime);
            $timeline->set_range($slot->starttime, $slot->endtime, true);
        }

        foreach ($blockers as $blocker) {
            $timeline->set_range($blocker->get('starttime'), $blocker->get('endtime'), false);
        }

        foreach ($blockingevents as $blockingevent) {
            $timeline->set_range(
                $blockingevent->starttime - ($blockingevent->extratimebefore ?? $extratimebefore) * 60,
                $blockingevent->endtime + ($blockingevent->extratimeafter ?? $extratimeafter) * 60,
                false
            );
        }

        $starttimes = [];
        $freemodegrid = (int)(get_config('mod_bookit', 'eventstartstepwidth') ?: 15) * 60;

        foreach ($slots as $slot) {
            if ($room->get('roommode') == room::MODE_FREE || $room->get('roommode') == room::MODE_TOP_TO_BOTTOM) {
                $offset = $slot->starttime % $freemodegrid;
                if ($offset != 0) {
                    $slot->starttime += $freemodegrid - $offset;
                }
                for ($time = $slot->starttime; $time <= $slot->endtime; $time += $freemodegrid) {
                    if (
                        $timeline->does_complete_range_equal(
                            $time - $extratimebefore * 60,
                            $time + ($duration + $extratimeafter) * 60,
                            true
                        )
                    ) {
                        $starttimes[$time] = (new DateTime())->setTimestamp($time)->format("H:i");
                        if ($room->get('roommode') == room::MODE_TOP_TO_BOTTOM) {
                            break;
                        }
                    }
                }
            } else if ($room->get('roommode') == room::MODE_SLOTS) {
                if (
                    $timeline->does_complete_range_equal(
                        $slot->starttime,
                        $slot->starttime + ($duration + $extratimebefore + $extratimeafter) * 60,
                        true
                    )
                ) {
                    $starttimes[$slot->starttime + $extratimebefore * 60] =
                            (new DateTime())->setTimestamp($slot->starttime + $extratimebefore * 60)->format("H:i");
                }
            }
        }

        if (!$allowpast) {
            $starttimes = array_filter(
                $starttimes,
                static fn(int $time): bool => !self::is_starttime_in_past($time),
                ARRAY_FILTER_USE_KEY
            );
        }

        if (empty($starttimes)) {
            return [[], 0];
        }

        return [$starttimes, null];
    }

    /**
     * Keep the edited event starttime selectable when service-team past booking is allowed.
     *
     * @param array $starttimes Map of start timestamp to display time (H:i).
     * @param int $excepteventid Event id currently being edited.
     * @param DateTime $date Selected calendar day.
     * @return array Map of start timestamp to display time (H:i).
     */
    private static function inject_editing_event_starttime(
        array $starttimes,
        int $excepteventid,
        int $bookitid,
        \DateTime $date
    ): array {
        global $DB;

        $event = $DB->get_record(
            'bookit_event',
            ['id' => $excepteventid, 'bookitid' => $bookitid],
            'starttime',
            MUST_EXIST
        );
        $currentstarttime = (int)$event->starttime;
        if ($currentstarttime <= 0) {
            return $starttimes;
        }

        $eventdate = (new \DateTime())->setTimestamp($currentstarttime)->setTime(0, 0);
        if ($eventdate->format('Y-m-d') !== $date->format('Y-m-d')) {
            return $starttimes;
        }

        if (!array_key_exists($currentstarttime, $starttimes)) {
            $timestring = (new \DateTime())->setTimestamp($currentstarttime)->format('H:i');
            $starttimes = [$currentstarttime => $timestring] + $starttimes;
        }

        return $starttimes;
    }

    /**
     * Execution for get_possible_slots external api.
     *
     * @param int $cmid
     * @param int $year
     * @param int $month
     * @param int $day
     * @param int $duration
     * @param int $roomid
     * @param ?int $excepteventid Optionally, an eventid to exclude from the blocking events.
     * @param int $currentstarttime Currently selected event start timestamp.
     * @param int $extratimebefore Submitted extra time before, or -1 when unchanged.
     * @param int $extratimeafter Submitted extra time after, or -1 when unchanged.
     * @return array
     */
    public static function execute(
        int $cmid,
        int $year,
        int $month,
        int $day,
        int $duration,
        int $roomid,
        ?int $excepteventid,
        int $currentstarttime = 0,
        int $extratimebefore = -1,
        int $extratimeafter = -1
    ): array {
        global $DB;

        [
            'cmid' => $cmid,
            'year' => $year,
            'month' => $month,
            'day' => $day,
            'duration' => $duration,
            'roomid' => $roomid,
            'excepteventid' => $excepteventid,
            'currentstarttime' => $currentstarttime,
            'extratimebefore' => $extratimebefore,
            'extratimeafter' => $extratimeafter,
        ] = self::validate_parameters(self::execute_parameters(), [
            'cmid' => $cmid,
            'year' => $year,
            'month' => $month,
            'day' => $day,
            'duration' => $duration,
            'roomid' => $roomid,
            'excepteventid' => $excepteventid,
            'currentstarttime' => $currentstarttime,
            'extratimebefore' => $extratimebefore,
            'extratimeafter' => $extratimeafter,
        ]);
        $cm = get_coursemodule_from_id('bookit', $cmid, 0, false, MUST_EXIST);
        $context = \context_module::instance($cmid);
        self::validate_context($context);
        require_capability('mod/bookit:addevent', $context);
        if ($excepteventid !== null) {
            $DB->get_record('bookit_event', [
                'id' => $excepteventid,
                'bookitid' => (int)$cm->instance,
            ], 'id', MUST_EXIST);
        }
        $allowpast = event_access_manager::can_manage_past_bookings($context);

        $selectedroom = room::get_record(['id' => $roomid], MUST_EXIST);
        $overwriteextratimebefore = $selectedroom->get('extratimebefore') !== null;
        $overwriteextratimeafter = $selectedroom->get('extratimeafter') !== null;

        // Event-level extra time is only editable when the room explicitly overrides the global value.
        if (!$overwriteextratimebefore) {
            $extratimebefore = -1;
        }
        if (!$overwriteextratimeafter) {
            $extratimeafter = -1;
        }

        // Resolve the values that are actually applied to this event.
        $effectiveextratimebefore = $extratimebefore >= 0
            ? $extratimebefore
            : (int)($selectedroom->get('extratimebefore')
                ?? get_config('mod_bookit', 'extratimebefore'));

        $effectiveextratimeafter = $extratimeafter >= 0
            ? $extratimeafter
            : (int)($selectedroom->get('extratimeafter')
                ?? get_config('mod_bookit', 'extratimeafter'));

        $date = new \DateTime("now");

        $date->setTime(0, 0);
        $date->setDate($year, $month, $day);

        [$starttimes, $status] = self::list_possible_starttimes($date, $duration, $roomid, $excepteventid, $allowpast);

        $beforeoutside = false;
        $afteroutside = false;
        if ($currentstarttime > 0 && ($extratimebefore >= 0 || $extratimeafter >= 0)) {
            $weekplanid = weekplan_room::get_applicable_weekplanid(
                $date->getTimestamp(),
                $roomid
            );

            if ($weekplanid) {
                $weekday = (int)$date->format('N') - 1;
                $weekstarttime =
                    $date->getTimestamp() - weekplan_manager::SECONDS_PER_DAY * $weekday;

                $timeline = new bool_timeline(false);

                foreach (
                    weekplan_manager::get_weekplanslots_for_weekday(
                        $weekplanid,
                        $weekday
                    ) as $slot
                ) {
                    $timeline->set_range(
                        event_manager::place_weekly_time_into_week(
                            $slot->starttime,
                            $weekstarttime
                        ),
                        event_manager::place_weekly_time_into_week(
                            $slot->endtime,
                            $weekstarttime
                        ),
                        true
                    );
                }

                if ($extratimebefore > 0) {
                    $beforeoutside = !$timeline->does_complete_range_equal(
                        $currentstarttime - $extratimebefore * 60,
                        $currentstarttime,
                        true
                    );
                }

                if ($extratimeafter > 0) {
                    $eventend = $currentstarttime + $duration * 60;

                    $afteroutside = !$timeline->does_complete_range_equal(
                        $eventend,
                        $eventend + $extratimeafter * 60,
                        true
                    );
                }
            }
        }
        if ($allowpast && $excepteventid) {
            $starttimes = self::inject_editing_event_starttime(
                $starttimes,
                $excepteventid,
                (int)$cm->instance,
                $date
            );
            if (!empty($starttimes)) {
                $status = null;
            }
        }

        $transformed = [];

        if ($status !== null && !has_capability('mod/bookit:managebasics', $context)) {
            // Only show users with managebasics cap detailed error.
            $status = 0;
        }

        foreach ($starttimes as $starttime => $starttimestring) {
            $transformed[] = [
                    "timestamp" => $starttime,
                    "string" => $starttimestring,
            ];
        }

        return [
            'slots' => $transformed,
            'status' => $status,
            'beforeoutside' => $beforeoutside,
            'afteroutside' => $afteroutside,
            'overwriteextratimebefore' => $overwriteextratimebefore,
            'overwriteextratimeafter' => $overwriteextratimeafter,
            'effectiveextratimebefore' => $effectiveextratimebefore,
            'effectiveextratimeafter' => $effectiveextratimeafter,
            'roomextratimebefore' => (int)($selectedroom->get('extratimebefore')
                ?? get_config('mod_bookit', 'extratimebefore')),
            'roomextratimeafter' => (int)($selectedroom->get('extratimeafter')
                ?? get_config('mod_bookit', 'extratimeafter')),
        ];
    }

    /**
     * Description of get_possible_slots return value.
     *
     * @return external_single_structure
     */
    public static function execute_returns(): external_single_structure {
        return
            new external_single_structure([
                'slots' => new external_multiple_structure(
                    new external_single_structure([
                        'timestamp' => new external_value(PARAM_INT),
                        'string' => new external_value(PARAM_TEXT),
                    ])
                ),
                'status' => new external_value(
                    PARAM_INT,
                    'Constant describing why there are no slots',
                    VALUE_OPTIONAL,
                ),

                'beforeoutside' => new external_value(PARAM_BOOL),
                'afteroutside' => new external_value(PARAM_BOOL),
                'overwriteextratimebefore' => new external_value(PARAM_BOOL),
                'overwriteextratimeafter' => new external_value(PARAM_BOOL),
                'effectiveextratimebefore' => new external_value(PARAM_INT),
                'effectiveextratimeafter' => new external_value(PARAM_INT),
                'roomextratimebefore' => new external_value(PARAM_INT, 'Default extra time before of the selected room'),
                'roomextratimeafter' => new external_value(PARAM_INT, 'Default extra time after of the selected room'),
            ]);
    }
}
