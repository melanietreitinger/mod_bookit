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
 * Data generator for mod_bookit
 *
 * @package     mod_bookit
 * @copyright   2024 Melanie Treitinger, Ruhr-Universität Bochum <melanie.treitinger@ruhr-uni-bochum.de>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use mod_bookit\local\entity\bookit_event;
use mod_bookit\local\entity\resource\bookit_resource;
use mod_bookit\local\entity\resource\bookit_resource_category;
use mod_bookit\local\install_helper;
use mod_bookit\local\manager\event_manager;
use mod_bookit\local\manager\resource_manager;

// phpcs:disable moodle.Commenting.ValidTags.Invalid
/**
 * Data generator for mod_bookit
 *
 * @package     mod_bookit
 * @copyright   2024 Melanie Treitinger, Ruhr-Universität Bochum <melanie.treitinger@ruhr-uni-bochum.de>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @SuppressWarnings(PHPMD)
 */
class mod_bookit_generator extends testing_module_generator {
// phpcs:enable moodle.Commenting.ValidTags.Invalid
    /**
     * Create a new event.
     * @param array $event
     * @return void
     * @throws dml_exception
     */
    final public function create_event(array $event) {
        global $DB;

        $userid = 2; // Default to admin.
        if (!empty($event['username'])) {
            $user = $DB->get_record('user', ['username' => $event['username']], 'id', MUST_EXIST);
            $userid = $user->id;
        }

        $roomid = 1;
        if (!empty($event['room'])) {
            $room = $DB->get_record_select(
                'bookit_room',
                $DB->sql_compare_text('name') . ' = ' . $DB->sql_compare_text(':name'),
                ['name' => $event['room']],
                'id',
                IGNORE_MULTIPLE
            );
            if ($room) {
                $roomid = (int)$room->id;
            }
        } else if (!empty($event['roomid'])) {
            $roomid = (int)$event['roomid'];
        }

        $personinchargeid = !empty($event['personincharge_username'])
            ? (int)$DB->get_field('user', 'id', ['username' => $event['personincharge_username']], MUST_EXIST)
            : 2;

        $otherexaminers = '';
        if (!empty($event['otherexaminer_usernames'])) {
            $usernames = array_filter(array_map('trim', explode(',', $event['otherexaminer_usernames'])));
            $ids = [];
            foreach ($usernames as $username) {
                $ids[] = (int)$DB->get_field('user', 'id', ['username' => $username], MUST_EXIST);
            }
            $otherexaminers = implode(',', $ids);
        }

        $supportpersons = '';
        if (!empty($event['supportperson_usernames'])) {
            $usernames = array_filter(array_map('trim', explode(',', $event['supportperson_usernames'])));
            $ids = [];
            foreach ($usernames as $username) {
                $ids[] = (int)$DB->get_field('user', 'id', ['username' => $username], MUST_EXIST);
            }
            $supportpersons = implode(',', $ids);
        }

        $starttime = strtotime($event['startdate']);
        $semester = isset($event['semester'])
            ? (int)$event['semester']
            : event_manager::get_current_semester($starttime);

        $e = new bookit_event(
            0,
            $event['name'],
            $semester,
            $event['institution'],
            $starttime,
            strtotime($event['enddate']),
            (int)($event['duration'] ?? 90),
            $roomid,
            (int)($event['participantsamount'] ?? rand(20, 250)),
            $event['compensationfordisadvantages'] ?? '',
            $event['bookingstatus'],
            $personinchargeid,
            $otherexaminers,
            (int)($event['coursetemplate'] ?? 0),
            $event['notes'] ?? 'External lorem ipsum',
            $event['internalnotes'] ?? 'Internal Lorem Ipsum dolor...',
            $supportpersons,
            (int)($event['extratimebefore'] ?? 15),
            (int)($event['extratimeafter'] ?? 15),
            null,
            $userid,
            $userid,
            time(),
            time(),
            [
            ],
        );

        $e->save($userid);
    }

    /**
     * Create a room for testing.
     *
     * @param array $room Room data (name, shortname, eventcolor, active)
     * @return int Inserted room ID
     */
    final public function create_room(array $room): int {
        global $DB;

        $record = new \stdClass();
        $record->name = $room['name'];
        $record->shortname = $room['shortname'] ?? substr($room['name'], 0, 6);
        $record->description = $room['description'] ?? '';
        $record->location = $room['location'] ?? '';
        $record->eventcolor = $room['eventcolor'] ?? '#3a87ad';
        if (!isset($room['active']) || !in_array($room['active'], [0, '0', false, 'false'], true)) {
            $record->active = 1;
        } else {
            $record->active = 0;
        }
        $record->roommode = $room['roommode'] ?? 0;
        $record->seats = $room['seats'] ?? 10;
        $record->extratimebefore = 0;
        $record->extratimeafter = 0;
        $record->preventoverlap = 0;
        $record->usermodified = 2;
        $record->timecreated = time();
        $record->timemodified = time();

        $roomid = (int)$DB->insert_record('bookit_room', $record);
        install_helper::create_default_weekplan();

        return $roomid;
    }

    /**
     * Create a resource category for testing.
     *
     * @param array $category Category data (name)
     * @return int Inserted category ID
     */
    final public function create_resource_category(array $category): int {
        $cat = new bookit_resource_category(null, $category['name'], $category['description'] ?? null, 0, true, 0, 0, 2);
        return resource_manager::save_category($cat, 2);
    }

    /**
     * Create a resource for testing.
     *
     * Accepts a "rooms" column with comma-separated room names (resolved to IDs).
     * Leave "rooms" empty or omit to create an "all rooms" resource (null roomids).
     *
     * @param array $resource Resource data (name, category_name, rooms, amount, active)
     * @return int Inserted resource ID
     */
    final public function create_resource(array $resource): int {
        global $DB;

        // Resolve category by name.
        $catname = $resource['category_name'] ?? ($resource['category'] ?? null);
        if ($catname) {
            $catrec = $DB->get_record_sql(
                "SELECT id FROM {bookit_resource_category} WHERE "
                . $DB->sql_compare_text('name') . " = " . $DB->sql_compare_text(':name'),
                ['name' => $catname],
                MUST_EXIST
            );
            $categoryid = $catrec->id;
        } else {
            throw new \coding_exception('Generator: resource requires category_name');
        }

        // Resolve rooms (comma-separated names) to IDs.
        $roomids = null;
        if (!empty($resource['rooms'])) {
            $names = array_filter(array_map('trim', explode(',', $resource['rooms'])));
            $roomids = [];
            foreach ($names as $rname) {
                $room = $DB->get_record_sql(
                    "SELECT id FROM {bookit_room} WHERE "
                    . $DB->sql_compare_text('name') . " = " . $DB->sql_compare_text(':name'),
                    ['name' => $rname],
                    MUST_EXIST
                );
                $roomids[] = (int)$room->id;
            }
        }

        $res = new bookit_resource(
            null,
            $resource['name'],
            $resource['description'] ?? null,
            $categoryid,
            (int)($resource['amount'] ?? 1),
            isset($resource['amountirrelevant']) ? (bool)$resource['amountirrelevant'] : false,
            0,
            isset($resource['active']) ? (bool)$resource['active'] : true,
            $roomids,
            0,
            0,
            2
        );
        return resource_manager::save_resource($res, 2);
    }

    /**
     * Link a catalog resource to an event for testing.
     *
     * @param array $link event_name, resource_name, optional amount, status, statusnote
     * @return int Inserted event_resource id
     */
    final public function create_event_resource(array $link): int {
        global $DB;

        $eventname = $link['event_name'] ?? $link['event'] ?? null;
        $resourcename = $link['resource_name'] ?? $link['resource'] ?? null;
        if ($eventname === null || $resourcename === null) {
            throw new \coding_exception('Generator: event_resource requires event_name and resource_name');
        }

        $eventid = (int)$DB->get_field_sql(
            'SELECT id FROM {bookit_event} WHERE ' . $DB->sql_compare_text('name') . ' = ' . $DB->sql_compare_text(':name'),
            ['name' => $eventname],
            MUST_EXIST
        );
        $resourceid = (int)$DB->get_field_sql(
            'SELECT id FROM {bookit_resource} WHERE ' . $DB->sql_compare_text('name') . ' = ' . $DB->sql_compare_text(':name'),
            ['name' => $resourcename],
            MUST_EXIST
        );

        return (int)$DB->insert_record('bookit_event_resource', (object)[
            'eventid' => $eventid,
            'resourceid' => $resourceid,
            'amount' => (int)($link['amount'] ?? 1),
            'status' => $link['status'] ?? 'requested',
            'statusnote' => $link['statusnote'] ?? null,
            'usermodified' => 2,
            'timecreated' => time(),
            'timemodified' => time(),
        ]);
    }

    /**
     * Create an institution for testing.
     *
     * @param array $institution
     * @return int
     * @throws dml_exception
     */
    final public function create_institution(array $institution): int {
        global $DB;

        return (int)$DB->insert_record('bookit_institution', (object)[
            'name' => $institution['name'],
            'internalnotes' => $institution['internalnotes'] ?? '',
            'active' => isset($institution['active']) ? (int)(bool)$institution['active'] : 1,
            'usermodified' => 2,
            'timecreated' => time(),
            'timemodified' => time(),
        ]);
    }

    /**
     * Create a blocker for testing.
     *
     * @param array $blockerdata
     * @return int
     */
    final public function create_blocker(array $blockerdata): int {
        global $DB;

        $roomid = null;
        if (!empty($blockerdata['room'])) {
            $roomid = (int)$DB->get_field_sql(
                'SELECT id
                   FROM {bookit_room}
                  WHERE ' . $DB->sql_compare_text('name') . ' = ' . $DB->sql_compare_text(':name'),
                ['name' => $blockerdata['room']],
                MUST_EXIST
            );
        } else if (array_key_exists('roomid', $blockerdata) && $blockerdata['roomid'] !== '') {
            $roomid = (int)$blockerdata['roomid'];
        }

        return (int)$DB->insert_record('bookit_blocker', (object)[
            'name' => $blockerdata['name'] ?? null,
            'starttime' => strtotime($blockerdata['startdate']),
            'endtime' => strtotime($blockerdata['enddate']),
            'roomid' => $roomid,
        ]);
    }

    /**
     * Create the agreed fresh-install baseline for tests.
     *
     * @return array
     */
    final public function create_fresh_install_baseline(): array {
        global $DB;

        install_helper::ensure_fresh_install_baseline();
        install_helper::ensure_optional_part_defaults(false);
        install_helper::ensure_booking_status_notification_defaults();
        install_helper::ensure_resource_status_notification_defaults();

        return [
            'roomid' => (int)$DB->get_field_sql(
                'SELECT id
                   FROM {bookit_room}
                  WHERE ' . $DB->sql_compare_text('name') . ' = ' . $DB->sql_compare_text(':name'),
                ['name' => install_helper::DEFAULT_ROOM_NAME],
                MUST_EXIST
            ),
            'weekplanid' => (int)$DB->get_field_sql(
                'SELECT id
                   FROM {bookit_weekplan}
                  WHERE ' . $DB->sql_compare_text('name') . ' = ' . $DB->sql_compare_text(':name'),
                ['name' => install_helper::DEFAULT_WEEKPLAN_NAME],
                MUST_EXIST
            ),
            'institutionid' => (int)$DB->get_field_sql(
                'SELECT id
                   FROM {bookit_institution}
                  WHERE ' . $DB->sql_compare_text('name') . ' = ' . $DB->sql_compare_text(':name'),
                ['name' => install_helper::DEFAULT_INSTITUTION_NAME],
                MUST_EXIST
            ),
        ];
    }
}
