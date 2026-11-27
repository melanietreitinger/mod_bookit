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
 * Checklist manager class.
 *
 * @package     mod_bookit
 * @copyright   2025 ssystems GmbH <oss@ssystems.de>
 * @author      Andreas Rosenthal
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_bookit\local\manager;

use dml_exception;
use mod_bookit\local\entity\masterchecklist\bookit_checklist_master;
use mod_bookit\local\entity\masterchecklist\bookit_checklist_category;
use mod_bookit\local\entity\masterchecklist\bookit_checklist_item;
use mod_bookit\local\entity\bookit_notification_slot;
use mod_bookit\local\manager\color_manager;
use mod_bookit\local\manager\event_access_manager;

/**
 * Checklist manager class.
 *
 * @package     mod_bookit
 * @copyright   2025 ssystems GmbH <oss@ssystems.de>
 * @author      Andreas Rosenthal
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class checklist_manager {
    /**
     * Get the default checklist master.
     *
     * @return bookit_checklist_master|null
     * @throws dml_exception
     */
    public static function get_default_master(): ?bookit_checklist_master {
        global $DB;
        $record = $DB->get_record("bookit_checklist_master", ["isdefault" => 1], '*', IGNORE_MULTIPLE);
        if (!$record) {
            return null;
        }
        return bookit_checklist_master::from_database($record->id);
    }

    /**
     * Get checklist categories from database.
     *
     * @param array $categories Array of category IDs to fetch.
     * @return array Array of bookit_checklist_category objects.
     * @throws dml_exception
     */
    public static function get_categories_by_ids(array $categories = []): array {
        global $DB;

        [$insql, $params] = $DB->get_in_or_equal($categories);
        $sql = "SELECT * FROM {bookitchecklistcategory} WHERE id $insql";
        $records = $DB->get_records_sql($sql, $params);

        return array_map(fn($record) => bookit_checklist_category::from_record($record), $records);
    }

    /**
     * Get checklist categories by master ID.
     *
     * @param int|null $masterid ID of the master checklist
     * @return array Array of bookit_checklist_category objects
     * @throws dml_exception
     */
    public static function get_categories_by_master_id(?int $masterid): array {
        global $DB;

        if ($masterid === null) {
            $masterid = self::get_default_master()->id;
        }

        $sql = "SELECT * FROM {bookit_checklist_category} WHERE masterid = :masterid";
        $params = ['masterid' => $masterid];
        $records = $DB->get_records_sql($sql, $params);

        return array_map(fn($record) => bookit_checklist_category::from_record($record), $records);
    }

    /**
     * Get checklist items by category ID.
     *
     * @param int $categoryid ID of the checklist category.
     * @return array Array of bookit_checklist_item objects.
     * @throws dml_exception
     */
    public static function get_items_by_category_id(int $categoryid): array {
        global $DB;

        $sql = "SELECT * FROM {bookit_checklist_item} WHERE categoryid = :categoryid";
        $params = ['categoryid' => $categoryid];
        $records = $DB->get_records_sql($sql, $params);

        return array_map(fn($record) => bookit_checklist_item::from_record($record), $records);
    }

    /**
     * Get all roles specific to BookIt.
     *
     * @return array Array of role objects for BookIt
     */
    public static function get_bookit_roles() {

        $targetshortnames = [
            'bookit_bookingperson',
            'bookit_examiner',
            'bookit_observer',
            'bookit_serviceteam',
            'bookit_supportonsite',
        ];
        $roles = get_all_roles();

        $bookitroles = [];
        foreach ($roles as $role) {
            if (in_array($role->shortname, $targetshortnames)) {
                $bookitroles[] = $role;
            }
        }
        return $bookitroles;
    }

    /**
     * BookIt roles that may be assigned to checklist items (excludes Observer).
     *
     * @return array Array of role objects
     */
    public static function get_assignable_checklist_roles(): array {
        return array_values(array_filter(
            self::get_bookit_roles(),
            static fn($role): bool => ($role->shortname ?? '') !== 'bookit_observer'
        ));
    }

    /**
     * Role id for bookit_observer, or null if the role is not installed.
     *
     * @return int|null
     */
    public static function get_observer_role_id(): ?int {
        foreach (self::get_bookit_roles() as $role) {
            if (($role->shortname ?? '') === 'bookit_observer') {
                return (int)$role->id;
            }
        }
        return null;
    }

    /**
     * Remove Observer from a list of checklist role ids before saving.
     *
     * @param array $roleids
     * @return array
     */
    public static function strip_observer_roleids(array $roleids): array {
        $observerid = self::get_observer_role_id();
        if ($observerid === null) {
            return array_values(array_map('intval', $roleids));
        }
        $filtered = [];
        foreach ($roleids as $roleid) {
            $id = (int)$roleid;
            if ($id !== $observerid) {
                $filtered[] = $id;
            }
        }
        return array_values($filtered);
    }

    /**
     * Absolute due timestamp for a checklist item relative to an event start.
     *
     * @param int $eventstart Event start unix timestamp
     * @param string|null $duedaysrelation none|before|after
     * @param int|null $duedaysoffset Day offset (not seconds)
     * @return int|null Null when no due date applies
     */
    public static function get_absolute_due_timestamp(
        int $eventstart,
        ?string $duedaysrelation,
        ?int $duedaysoffset
    ): ?int {
        if ($eventstart <= 0) {
            return null;
        }
        $relation = $duedaysrelation ?? 'none';
        if ($relation === '' || $relation === 'none') {
            return null;
        }
        $days = max(0, (int)($duedaysoffset ?? 0));
        $offset = $days * DAYSECS;
        if ($relation === 'before') {
            return $eventstart - $offset;
        }
        if ($relation === 'after') {
            return $eventstart + $offset;
        }
        return null;
    }

    /**
     * Whether an open checklist item is overdue for an event.
     *
     * @param int $eventstart
     * @param string|null $duedaysrelation
     * @param int|null $duedaysoffset
     * @param bool $done
     * @param int|null $now Defaults to time()
     * @return bool
     */
    public static function is_checklist_item_overdue(
        int $eventstart,
        ?string $duedaysrelation,
        ?int $duedaysoffset,
        bool $done,
        ?int $now = null
    ): bool {
        if ($done) {
            return false;
        }
        $due = self::get_absolute_due_timestamp($eventstart, $duedaysrelation, $duedaysoffset);
        if ($due === null) {
            return false;
        }
        $now = $now ?? time();
        return $due < $now;
    }

    /**
     * Get all BookIt role IDs assigned to a user.
     *
     * @param int $userid
     * @return int[]
     */
    public static function get_user_bookit_role_ids(int $userid): array {
        global $DB;

        $roles = self::get_bookit_roles();
        if (empty($roles)) {
            return [];
        }

        $roleids = array_map(fn($role) => (int)$role->id, $roles);
        [$insql, $params] = $DB->get_in_or_equal($roleids, SQL_PARAMS_NAMED, 'roleid');
        $params['userid'] = $userid;

        $sql = "SELECT DISTINCT ra.roleid
                  FROM {role_assignments} ra
                 WHERE ra.userid = :userid
                   AND ra.roleid $insql";

        $records = $DB->get_fieldset_sql($sql, $params);
        return array_map('intval', $records);
    }

    /**
     * Get all rooms available for BookIt.
     *
     * @return array Array of room records from database
     * @throws dml_exception
     */
    public static function get_bookit_rooms() {
        global $DB;

        $records = $DB->get_records('bookit_room', null, 'name ASC');

        return array_values(array_map(function ($record) {
            $eventcolor = $record->eventcolor ?? '';
            $textcolor = color_manager::get_textcolor_for_background($eventcolor);
            $textclass = $textcolor === '#000' ? 'text-dark' : 'text-light';

            $record->textclass = $textclass;

            return $record;
        }, $records));
    }

    /**
     * Get a single room by ID.
     *
     * @param int $roomid The ID of the room
     * @return object|null Room record or null if not found
     * @throws dml_exception
     */
    public static function get_room_by_id(int $roomid): ?object {
        global $DB;

        $record = $DB->get_record('bookit_room', ['id' => $roomid]);

        if (!$record) {
            return null;
        }

        $eventcolor = $record->eventcolor ?? '';
        $textcolor = color_manager::get_textcolor_for_background($eventcolor);
        $textclass = $textcolor === '#000' ? 'text-dark' : 'text-light';

        $record->textclass = $textclass;

        return $record;
    }

    /**
     * Tell whether a list of room ids covers every existing room.
     *
     * A checklist item is valid for all rooms when at least one room exists and each existing
     * room is assigned to it. Ids of rooms that no longer exist are ignored.
     *
     * @param array $roomids Room ids assigned to a checklist item
     * @return bool
     * @throws dml_exception
     */
    public static function covers_all_rooms(array $roomids): bool {
        global $DB;

        $existingids = array_map('intval', $DB->get_fieldset_select('bookit_room', 'id', ''));
        if (empty($existingids)) {
            return false;
        }

        return empty(array_diff($existingids, array_map('intval', $roomids)));
    }

    /**
     * Get the readable name for a checklist item state.
     *
     * @param int $state The state value
     * @return string Localized state name
     */
    public static function get_checklistitem_statename(int $state): string {

        $reflection = new \ReflectionClass(bookit_checklist_item::class);
        $constants = $reflection->getConstants();

        $constantname = array_search($state, $constants, true);

        if (!$constantname) {
            $constantname = array_search(0, $constants, true);
        }

        return get_string(strtolower($constantname), 'mod_bookit');
    }

    /**
     * Get the readable name for a notification slot type.
     *
     * @param int $type The notification type value
     * @return string Localized notification type name
     */
    public static function get_notification_slot_type(int $type): string {

        $reflection = new \ReflectionClass(bookit_notification_slot::class);
        $constants = $reflection->getConstants();

        $constantname = array_search($type, $constants, true);

        if (!$constantname) {
            $constantname = array_search(0, $constants, true);
        }

        return get_string(strtolower($constantname), 'mod_bookit');
    }

    /**
     * Get room name by room ID.
     *
     * @param int $roomid The ID of the room
     * @return string Room name or empty string if not found
     */
    public static function get_roomname_by_id(int $roomid): string {
        $room = self::get_room_by_id($roomid);
        return $room ? $room->name : '';
    }

    /**
     * Get role name by role ID.
     *
     * @param int $roleid The ID of the role
     * @return string Role name or empty string if not found
     */
    public static function get_rolename_by_id(int $roleid): string {
        $roles = self::get_bookit_roles();
        $rolematch = array_filter($roles, fn($item) => $item->id == $roleid);
        if (!empty($rolematch)) {
            return reset($rolematch)->name;
        }
        return '';
    }

    /**
     * Get role by role ID.
     *
     * @param int $roleid The ID of the role
     * @return object|null Role object or null if not found
     */
    public static function get_role_by_id(int $roleid): ?object {
        $roles = self::get_bookit_roles();
        $rolematch = array_filter($roles, fn($item) => $item->id == $roleid);
        if (!empty($rolematch)) {
            return reset($rolematch);
        }
        return null;
    }

    /**
     * Check if current user has a specific role ID in any context.
     *
     * @param int $roleid Role ID to check
     * @return bool True if user has the role
     */
    public static function user_has_bookit_role(int $roleid): bool {
        global $USER, $DB;

        $sql = "SELECT COUNT(*)
                FROM {role_assignments} ra
                WHERE ra.roleid = ?
                AND ra.userid = ?";

        return $DB->count_records_sql($sql, [$roleid, $USER->id]) > 0;
    }

    /**
     * Whether a master checklist category still has items.
     *
     * @param int $categoryid
     * @return bool
     */
    public static function category_has_items(int $categoryid): bool {
        global $DB;
        return $DB->record_exists('bookit_checklist_item', ['categoryid' => $categoryid]);
    }

    /**
     * Whether a master item has any event checklist state rows.
     *
     * @param int $itemid
     * @return bool
     */
    public static function item_has_event_states(int $itemid): bool {
        global $DB;
        return $DB->record_exists('bookit_event_checklist_state', ['checklistitemid' => $itemid]);
    }

    /**
     * Guard category delete — throws when the category still contains items.
     *
     * @param int $categoryid
     * @return void
     * @throws \moodle_exception
     */
    public static function assert_can_delete_category(int $categoryid): void {
        if (self::category_has_items($categoryid)) {
            throw new \moodle_exception('checklistcategory_has_items', 'mod_bookit');
        }
    }

    /**
     * Whether the item is shown on a confirmed booking or already has a saved state.
     *
     * Shown means: the item belongs to the default master checklist, has a category,
     * is active, and at least one booking is confirmed. Event pages list that master.
     *
     * @param int $itemid
     * @return bool
     */
    public static function item_is_assigned(int $itemid): bool {
        if (self::item_has_event_states($itemid)) {
            return true;
        }
        return self::item_is_shown_on_confirmed_booking($itemid);
    }

    /**
     * Active item of the default master, displayed because a confirmed booking exists.
     *
     * @param int $itemid
     * @return bool
     */
    public static function item_is_shown_on_confirmed_booking(int $itemid): bool {
        global $DB;

        $default = self::get_default_master();
        if ($default === null) {
            return false;
        }

        $sql = "SELECT i.id
                  FROM {bookit_checklist_item} i
                 WHERE i.id = :itemid
                   AND i.masterid = :masterid
                   AND i.categoryid IS NOT NULL
                   AND i.categoryid <> 0
                   AND COALESCE(i.active, 1) = 1
                   AND EXISTS (
                       SELECT 1
                         FROM {bookit_event} e
                        WHERE e.bookingstatus = :confirmed
                   )";

        return $DB->record_exists_sql($sql, [
            'itemid' => $itemid,
            'masterid' => $default->id,
            'confirmed' => event_access_manager::BOOKINGSTATUS_CONFIRMED,
        ]);
    }

    /**
     * Guard item delete. Assigned items can only be deactivated.
     *
     * @param int $itemid
     * @return void
     * @throws \moodle_exception
     */
    public static function assert_can_delete_item(int $itemid): void {
        if (self::item_is_assigned($itemid)) {
            throw new \moodle_exception('checklistitem_has_event_states', 'mod_bookit');
        }
    }

    /**
     * Guard deleting a whole checklist while one of its items is assigned.
     *
     * Does not delete the master row. Callers keep the existing no-op delete.
     *
     * @param int $masterid
     * @return void
     * @throws \moodle_exception
     */
    public static function assert_can_delete_master(int $masterid): void {
        global $DB;

        $itemids = $DB->get_fieldset_select('bookit_checklist_item', 'id', 'masterid = ?', [$masterid]);
        foreach ($itemids as $itemid) {
            if (self::item_is_assigned((int) $itemid)) {
                throw new \moodle_exception('checklistmaster_has_assigned_items', 'mod_bookit');
            }
        }
    }

    /**
     * Set master checklist item active flag.
     *
     * @param int $itemid
     * @param bool $active
     * @return void
     */
    public static function set_item_active(int $itemid, bool $active): void {
        $item = bookit_checklist_item::from_database($itemid);
        $item->active = $active ? 1 : 0;
        $item->save();
    }
}
