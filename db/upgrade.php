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
 * Upgrade script.
 *
 * @package     mod_bookit
 * @copyright   2024 Melanie Treitinger, Ruhr-Universität Bochum <melanie.treitinger@ruhr-uni-bochum.de>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Upgrade script.
 *
 * @param int $oldversion
 * @return bool
 * @throws ddl_exception
 * @throws ddl_field_missing_exception
 * @throws ddl_table_missing_exception
 */
function xmldb_bookit_upgrade(int $oldversion): bool {
    global $DB;

    $dbman = $DB->get_manager();

    if ($oldversion < 2026102600) {
        $table = new xmldb_table('bookit_event');
        $field = new xmldb_field(
            'totalparticipantsamount',
            XMLDB_TYPE_INTEGER,
            '11',
            null,
            null,
            null,
            null,
            'participantsamount'
        );

        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        upgrade_mod_savepoint(true, 2026102600, 'bookit');
    }

    if ($oldversion < 2026121700) {
        $eventtable = new xmldb_table('bookit_event');
        $bookitid = new xmldb_field(
            'bookitid',
            XMLDB_TYPE_INTEGER,
            '10',
            null,
            null,
            null,
            null,
            'id'
        );
        if (!$dbman->field_exists($eventtable, $bookitid)) {
            $dbman->add_field($eventtable, $bookitid);
        }

        $bookitidindex = new xmldb_index('bookitid_starttime', XMLDB_INDEX_NOTUNIQUE, ['bookitid', 'starttime']);
        if (!$dbman->index_exists($eventtable, $bookitidindex)) {
            $dbman->add_index($eventtable, $bookitidindex);
        }

        $bookitidkey = new xmldb_key('bookitid_fk', XMLDB_KEY_FOREIGN, ['bookitid'], 'bookit', ['id']);
        $dbman->add_key($eventtable, $bookitidkey);

        // Assign existing events automatically where there is exactly one activity.
        $instances = $DB->get_records('bookit', [], 'id ASC', 'id');
        if (count($instances) === 1) {
            $instance = reset($instances);
            $DB->set_field_select('bookit_event', 'bookitid', (int)$instance->id, 'bookitid IS NULL');
        }

        // The event-resource relation must reference events, not activity instances.
        $eventresourcetable = new xmldb_table('bookit_event_resource');
        $eventidkey = new xmldb_key('eventid_fk', XMLDB_KEY_FOREIGN, ['eventid'], 'bookit', ['id']);
        $dbman->drop_key($eventresourcetable, $eventidkey);
        $eventidkey = new xmldb_key('eventid_fk', XMLDB_KEY_FOREIGN, ['eventid'], 'bookit_event', ['id']);
        $dbman->add_key($eventresourcetable, $eventidkey);

        upgrade_mod_savepoint(true, 2026121700, 'bookit');
    }

    if ($oldversion < 2026121701) {
        if ($DB->record_exists('bookit', ['id' => 1])) {
            $DB->set_field_select('bookit_event', 'bookitid', 1, 'bookitid IS NULL');
        }

        upgrade_mod_savepoint(true, 2026121701, 'bookit');
    }

    return true;
}
