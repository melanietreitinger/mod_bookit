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
 * Custom field handler for BookIt booking events (#97).
 *
 * @package     mod_bookit
 * @copyright   2026 Vadym Kuzyak, Humboldt-Universität zu Berlin
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_bookit\customfield;

use core_customfield\api;
use core_customfield\field_controller;

/**
 * Handler for admin-configurable, global booking-form fields.
 */
class event_handler extends \core_customfield\handler {
    /** @var self|null Singleton instance. */
    protected static $singleton;

    /**
     * Return the singleton handler.
     *
     * @param int $itemid
     * @return \core_customfield\handler
     */
    public static function create(int $itemid = 0): \core_customfield\handler {
        if (self::$singleton === null) {
            self::$singleton = new self(0);
        }
        return self::$singleton;
    }
    /**
     * Context in which the fields are configured (global -> system).
     *
     * @return \context
     */
    public function get_configuration_context(): \context {
        return \context_system::instance();
    }

    /**
     * URL of the field-management page.
     *
     * @return \moodle_url
     */
    public function get_configuration_url(): \moodle_url {
        return new \moodle_url('/mod/bookit/admin/customfield.php');
    }

    /**
     * Context of a single instance. Fields are global, so system context.
     *
     * @param int $instanceid
     * @return \context
     */
    public function get_instance_context(int $instanceid = 0): \context {
        return \context_system::instance();
    }

    /**
     * Who may configure the field definitions.
     *
     * @return bool
     */
    public function can_configure(): bool {
        return has_capability('mod/bookit:managebasics', $this->get_configuration_context());
    }

    /**
     * Hide the core "Unique data" option and keep it disabled for BookIt fields.
     *
     * @param \MoodleQuickForm $mform
     */
    public function config_form_definition(\MoodleQuickForm $mform) {
        $mform->removeElement('configdata[uniquevalues]');
        $mform->addElement('hidden', 'configdata[uniquevalues]', 0);
        $mform->setType('configdata[uniquevalues]', PARAM_BOOL);
        $mform->setConstant('configdata[uniquevalues]', 0);
    }

    /**
     * Who may edit a field value on an instance (form access is gated separately).
     *
     * @param field_controller $field
     * @param int $instanceid
     * @return bool
     */
    public function can_edit(field_controller $field, int $instanceid = 0): bool {
        return true;
    }

    /**
     * Who may view a field value on an instance.
     *
     * @param field_controller $field
     * @param int $instanceid
     * @return bool
     */
    public function can_view(field_controller $field, int $instanceid): bool {
        return true;
    }

    /**
     * Restores custom field data for an event from a backup.
     *
     * @param \restore_task $task
     * @param array $data
     * @return int|null
     */
    public function restore_instance_data_from_backup(\restore_task $task, array $data): ?int {
        $eventid = (int)$data['newevent'];
        $context = $this->get_instance_context($eventid);
        $fields = $this->get_editable_fields($eventid);
        $records = api::get_instance_fields_data($fields, $eventid);
        $target = $task->get_target();
        $override = ($target != \backup::TARGET_CURRENT_ADDING && $target != \backup::TARGET_EXISTING_ADDING);

        foreach ($records as $record) {
            $field = $record->get_field();
            if ($field->get('shortname') !== $data['shortname'] || $field->get('type') !== $data['type']) {
                continue;
            }
            if (!$record->get('id') || $override) {
                $value = $data[$record->datafield()];
                $record->set($record->datafield(), $value);
                $record->set('value', $value);
                $record->set('valueformat', $data['valueformat']);
                $record->set('valuetrust', !empty($data['valuetrust']));
                $record->set('contextid', $context->id);
                $record->save();
            }
            return (int)$record->get('id');
        }
        return null;
    }
}
