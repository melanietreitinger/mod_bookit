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
 * All the steps to restore mod_bookit are defined here.
 *
 * @package     mod_bookit
 * @category    backup
 * @copyright   2024 Melanie Treitinger, Ruhr-Universität Bochum <melanie.treitinger@ruhr-uni-bochum.de>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// More information about the backup process: {@link https://docs.moodle.org/dev/Backup_API}.
// More information about the restore process: {@link https://docs.moodle.org/dev/Restore_API}.

/**
 * Defines the structure step to restore one mod_bookit activity.
 */
// phpcs:disable moodle.Commenting.ValidTags.Invalid,moodle.Commenting.DocblockDescription.Missing
/**
 * @SuppressWarnings(PHPMD)
 */
class restore_bookit_activity_structure_step extends restore_activity_structure_step {
// phpcs:enable moodle.Commenting.ValidTags.Invalid,moodle.Commenting.DocblockDescription.Missing
    /**
     * Defines the structure to be restored.
     *
     * @return restore_path_element[].
     */
    protected function define_structure() {
        $paths = [];
        $paths[] = new restore_path_element('bookit', '/activity/bookit');
        $paths[] = new restore_path_element('bookit_event', '/activity/bookit/events/event');
        $paths[] = new restore_path_element(
            'bookit_event_customfield',
            '/activity/bookit/events/event/eventcustomfields/eventcustomfield'
        );
        $paths[] = new restore_path_element(
            'bookit_event_resource',
            '/activity/bookit/events/event/eventresources/eventresource'
        );
        $paths[] = new restore_path_element(
            'bookit_event_checklist_state',
            '/activity/bookit/events/event/checkliststates/checkliststate'
        );
        $paths[] = new restore_path_element(
            'bookit_event_history',
            '/activity/bookit/events/event/historyentries/historyentry'
        );

        return $this->prepare_activity_structure($paths);
    }

    /**
     * Processes the BookIt activity restore data.
     *
     * @param array $data Parsed element data.
     */
    protected function process_bookit($data) {
        global $DB;

        $data = (object) $data;
        $oldid = $data->id;
        $data->course = $this->get_courseid();

        $newitemid = $DB->insert_record('bookit', $data);
        $this->apply_activity_instance($newitemid);
        $this->set_mapping('bookit', $oldid, $newitemid);
    }

    /**
     * Restores an event and maps it to the restored BookIt activity.
     *
     * @param array $data Parsed element data.
     */
    protected function process_bookit_event($data) {
        global $DB;

        $data = (object)$data;
        $oldid = (int)$data->id;
        $data->bookitid = $this->get_new_parentid('bookit');
        $data->otherexaminers = $this->remap_user_list($data->otherexaminers ?? '');
        $data->supportpersons = $this->remap_user_list($data->supportpersons ?? '');

        foreach (['roomid' => 'bookit_room', 'institutionid' => 'bookit_institution'] as $field => $table) {
            if (!empty($data->$field) && !$DB->record_exists($table, ['id' => $data->$field])) {
                throw new \moodle_exception('invalidrecord', 'error', '', $table . ' id ' . $data->$field);
            }
        }

        $newid = $DB->insert_record('bookit_event', $data);
        $this->set_mapping('bookit_event', $oldid, $newid);
    }

    /**
     * Restores a custom field value for an event.
     *
     * @param array $data Parsed element data.
     */
    protected function process_bookit_event_customfield($data) {
        $data['newevent'] = $this->get_new_parentid('bookit_event');
        $handler = \mod_bookit\customfield\event_handler::create();
        $newid = $handler->restore_instance_data_from_backup($this->task, $data);
        if ($newid) {
            $handler->restore_define_structure($this, $newid, $data['id']);
        }
    }

    /**
     * Restores an event's resource link to the target site's shared resource catalog.
     *
     * @param array $data Parsed element data.
     */
    protected function process_bookit_event_resource($data) {
        global $DB;

        $data = (object)$data;
        $oldid = (int)$data->id;
        $data->eventid = $this->get_new_parentid('bookit_event');
        if (!$DB->record_exists('bookit_resource', ['id' => $data->resourceid])) {
            throw new \moodle_exception('invalidrecord', 'error', '', 'bookit_resource id ' . $data->resourceid);
        }

        $newid = $DB->insert_record('bookit_event_resource', $data);
        $this->set_mapping('bookit_event_resource', $oldid, $newid);
    }

    /**
     * Restores an event's state against the target site's shared checklist items.
     *
     * @param array $data Parsed element data.
     */
    protected function process_bookit_event_checklist_state($data) {
        global $DB;

        $data = (object)$data;
        $data->eventid = $this->get_new_parentid('bookit_event');
        if (!$DB->record_exists('bookit_checklist_item', ['id' => $data->checklistitemid])) {
            throw new \moodle_exception(
                'invalidrecord',
                'error',
                '',
                'bookit_checklist_item id ' . $data->checklistitemid
            );
        }

        $DB->insert_record('bookit_event_checklist_state', $data);
    }

    /**
     * Restores a booking history entry.
     *
     * @param array $data Parsed element data.
     */
    protected function process_bookit_event_history($data) {
        global $DB;

        $data = (object)$data;
        $data->eventid = $this->get_new_parentid('bookit_event');
        $DB->insert_record('bookit_event_history', $data);
    }

    /**
     * Remap a comma-separated list of user IDs.
     *
     * @param string $userids
     * @return string
     */
    private function remap_user_list(string $userids): string {
        $mappedids = [];
        foreach (array_filter(array_map('intval', explode(',', $userids))) as $userid) {
            $mappedid = $this->get_mappingid('user', $userid, 0);
            if ($mappedid) {
                $mappedids[] = (int)$mappedid;
            }
        }

        return implode(',', array_unique($mappedids));
    }

    /**
     * Defines post-execution actions.
     */
    protected function after_execute() {
        $this->add_related_files('mod_bookit', 'intro', null);
    }
}
