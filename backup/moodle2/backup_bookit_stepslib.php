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
 * Backup steps for mod_bookit are defined here.
 *
 * @package     mod_bookit
 * @category    backup
 * @copyright   2024 Melanie Treitinger, Ruhr-Universität Bochum <melanie.treitinger@ruhr-uni-bochum.de>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// More information about the backup process: {@link https://docs.moodle.org/dev/Backup_API}.
// More information about the restore process: {@link https://docs.moodle.org/dev/Restore_API}.

/**
 * Define the complete structure for backup, with file and id annotations.
 */
// phpcs:disable moodle.Commenting.ValidTags.Invalid,moodle.Commenting.DocblockDescription.Missing
/**
 * @SuppressWarnings(PHPMD)
 */
class backup_bookit_activity_structure_step extends backup_activity_structure_step {
// phpcs:enable moodle.Commenting.ValidTags.Invalid,moodle.Commenting.DocblockDescription.Missing
    /**
     * Defines the structure of the resulting xml file.
     *
     * @return backup_nested_element The structure wrapped by the common 'activity' element.
     */
    protected function define_structure() {
        $bookit = new backup_nested_element('bookit', ['id'], [
            'course',
            'name',
            'timecreated',
            'timemodified',
            'intro',
            'introformat',
        ]);
        $events = new backup_nested_element('events');
        $event = new backup_nested_element('event', ['id'], [
            'bookitid',
            'name',
            'semester',
            'institutionid',
            'starttime',
            'endtime',
            'duration',
            'roomid',
            'participantsamount',
            'totalparticipantsamount',
            'compensationfordisadvantages',
            'bookingstatus',
            'personinchargeid',
            'otherexaminers',
            'coursetemplate',
            'notes',
            'internalnotes',
            'supportpersons',
            'extratimebefore',
            'extratimeafter',
            'refcourseid',
            'usercreated',
            'usermodified',
            'timecreated',
            'timemodified',
        ]);
        $eventcustomfields = new backup_nested_element('eventcustomfields');
        $eventcustomfield = new backup_nested_element('eventcustomfield', ['id'], [
            'shortname',
            'type',
            'intvalue',
            'decvalue',
            'shortcharvalue',
            'charvalue',
            'value',
            'valueformat',
            'valuetrust',
        ]);
        $eventresources = new backup_nested_element('eventresources');
        $eventresource = new backup_nested_element('eventresource', ['id'], [
            'resourceid',
            'amount',
            'status',
            'usermodified',
            'timecreated',
            'timemodified',
        ]);
        $checkliststates = new backup_nested_element('checkliststates');
        $checkliststate = new backup_nested_element('checkliststate', ['id'], [
            'checklistitemid',
            'userid',
            'done',
            'usermodified',
            'timecreated',
            'timemodified',
        ]);
        $historyentries = new backup_nested_element('historyentries');
        $historyentry = new backup_nested_element('historyentry', ['id'], [
            'action',
            'oldstatus',
            'newstatus',
            'changedfields',
            'recoverymarker',
            'usermodified',
            'timecreated',
        ]);

        $bookit->add_child($events);
        $events->add_child($event);
        $event->add_child($eventcustomfields);
        $eventcustomfields->add_child($eventcustomfield);
        $event->add_child($eventresources);
        $eventresources->add_child($eventresource);
        $event->add_child($checkliststates);
        $checkliststates->add_child($checkliststate);
        $event->add_child($historyentries);
        $historyentries->add_child($historyentry);

        $bookit->set_source_table('bookit', ['id' => backup::VAR_ACTIVITYID]);
        $event->set_source_table('bookit_event', ['bookitid' => backup::VAR_PARENTID], 'id ASC');
        $eventcustomfield->set_source_sql(
            "SELECT cfd.id, cff.shortname, cff.type, cfd.intvalue, cfd.decvalue, cfd.shortcharvalue,
                    cfd.charvalue, cfd.value, cfd.valueformat, cfd.valuetrust
               FROM {customfield_data} cfd
               JOIN {customfield_field} cff ON cff.id = cfd.fieldid
               JOIN {customfield_category} cfc ON cfc.id = cff.categoryid
              WHERE cfd.instanceid = ?
                AND cfc.component = 'mod_bookit'
                AND cfc.area = 'event'
           ORDER BY cff.sortorder, cfd.id",
            [backup::VAR_PARENTID]
        );
        $eventresource->set_source_table('bookit_event_resource', ['eventid' => backup::VAR_PARENTID], 'id ASC');
        $checkliststate->set_source_table('bookit_event_checklist_state', ['eventid' => backup::VAR_PARENTID], 'id ASC');
        $historyentry->set_source_table('bookit_event_history', ['eventid' => backup::VAR_PARENTID], 'id ASC');

        $event->annotate_ids('user', 'personinchargeid');
        $event->annotate_ids('user', 'usercreated');
        $event->annotate_ids('user', 'usermodified');
        $event->annotate_ids('course', 'coursetemplate');
        $event->annotate_ids('course', 'refcourseid');
        $eventcustomfield->annotate_files('customfield_textarea', 'value', 'id');
        $eventresource->annotate_ids('user', 'usermodified');
        $checkliststate->annotate_ids('user', 'userid');
        $checkliststate->annotate_ids('user', 'usermodified');
        $historyentry->annotate_ids('user', 'usermodified');

        $bookit->annotate_files('mod_bookit', 'intro', null);

        return $this->prepare_activity_structure($bookit);
    }
}
