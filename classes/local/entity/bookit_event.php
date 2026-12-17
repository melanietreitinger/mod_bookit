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
 * Database class for bookit_events.
 *
 * @package     mod_bookit
 * @copyright   2024 Justus Dieckmann, Universität Münster
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_bookit\local\entity;

use coding_exception;
use dml_exception;
use mod_bookit\local\entity\resource\bookit_resource_status;
use mod_bookit\local\persistent\room;

/**
 * Database class for bookit_events.
 *
 * @package     mod_bookit
 * @copyright   2024 Justus Dieckmann, Universität Münster
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
// phpcs:disable moodle.Commenting.ValidTags.Invalid,moodle.Commenting.DocblockDescription.Missing
/**
 * @SuppressWarnings(PHPMD)
 */
class bookit_event {
// phpcs:enable moodle.Commenting.ValidTags.Invalid,moodle.Commenting.DocblockDescription.Missing
    /**
     * Create a new instance of this class.
     *
     * @param int $id
     * @param string $name
     * @param int|null $semester
     * @param int $institutionid
     * @param int $starttime
     * @param int $endtime
     * @param int|null $duration
     * @param int $roomid
     * @param int|null $participantsamount
     * @param string|null $compensationfordisadvantages
     * @param int|null $bookingstatus
     * @param int|null $personinchargeid
     * @param string|null $otherexaminers
     * @param int|null $coursetemplate
     * @param string|null $notes
     * @param string|null $internalnotes
     * @param string|null $supportpersons
     * @param int $extratimebefore
     * @param int $extratimeafter
     * @param mixed $refcourseid
     * @param int|null $usercreated
     * @param int|null $usermodified
     * @param int|null $timecreated
     * @param int|null $timemodified
     * @param array $resources
     * @param int|null $totalparticipantsamount
     * @param int|null $bookitid
     */
    public function __construct(
        /** @var int $id */
        public int $id,
        /** @var string $name */
        public string $name,
        /** @var int|null $semester */
        public ?int $semester,
        /** @var int $institutionid */
        public int $institutionid,
        /** @var int $starttime */
        public int $starttime,
        /** @var int $endtime */
        public int $endtime,
        /** @var int|null $duration */
        public ?int $duration,
        /** @var int $roomid */
        public int $roomid,
        /** @var int|null $participantsamount */
        public ?int $participantsamount,
        /** @var string|null $compensationfordisadvantages */
        public ?string $compensationfordisadvantages,
        /** @var int|null $bookingstatus */
        public ?int $bookingstatus,
        /** @var int|null $personinchargeid */
        public ?int $personinchargeid,
        /** @var string|null $otherexaminers */
        public ?string $otherexaminers,
        /** @var int|null $coursetemplate */
        public ?int $coursetemplate,
        /** @var string|null $notes */
        public ?string $notes,
        /** @var string|null $internalnotes */
        public ?string $internalnotes,
        /** @var string|null $supportpersons */
        public ?string $supportpersons,
        /** @var int $extratimebefore */
        public int $extratimebefore,
        /** @var int $extratimeafter */
        public int $extratimeafter,
        /** @var mixed $refcourseid */
        public mixed $refcourseid,
        /** @var int|null $usercreated Booking person / original creator */
        public ?int $usercreated,
        /** @var int|null $usermodified Last editor */
        public ?int $usermodified,
        /** @var int|null $timecreated */
        public ?int $timecreated,
        /** @var int|null $timemodified */
        public ?int $timemodified,
        /** @var array $resources */
        public array $resources,
        /** @var int|null $totalparticipantsamount Actual total number of participants */
        public ?int $totalparticipantsamount = null,
        /** @var int|null $bookitid Owning BookIt activity instance */
        public ?int $bookitid = null,
    ) {
    }

    /**
     * Fetch a record from the database and return an object.
     *
     * @param int $id id of event to fetch.
     * @return self
     * @throws dml_exception|coding_exception
     */
    public static function from_database(int $id, ?int $bookitid = null): self {
        global $DB;
        $conditions = ['id' => $id];
        if ($bookitid !== null) {
            $conditions['bookitid'] = $bookitid;
        }
        $record = $DB->get_record('bookit_event', $conditions, '*', MUST_EXIST);

        $mappings = $DB->get_records('bookit_event_resource', ['eventid' => $record->id]);
        $map = [];
        foreach ($mappings as $mapping) {
            $map[] = (object)[
                'resourceid' => $mapping->resourceid,
                'amount'     => $mapping->amount,
            ];
        }
        $record->resources = $map;

        return self::from_record($record);
    }

    /**
     * Create an object from a stdClass or array record.
     *
     * @param array|object $record
     * @return self
     * @throws coding_exception
     * @throws dml_exception
     */
    public static function from_record(array|object $record): self {
        $record = (object) $record;

        $room = !empty($record->roomid) ? room::get_record(['id' => $record->roomid], IGNORE_MISSING) : null;

        return new self(
            $record->id ?? null,
            $record->name,
            $record->semester,
            $record->institutionid,
            $record->starttime,
            $record->endtime,
            $record->duration,
            $record->roomid,
            $record->participantsamount ?? null,
            $record->compensationfordisadvantages ?? null,
            $record->bookingstatus ?? 0,
            $record->personinchargeid ?? null,
            ltrim(is_array($record->otherexaminers ?? [])
                ? implode(',', $record->otherexaminers ?? [])
                : ($record->otherexaminers ?? ''), ','),
            $record->coursetemplate ?? 0,
            $record->notes ?? null,
            $record->internalnotes ?? null,
            $record->supportpersons ?? null,
            $record->extratimebefore ?? $room?->get('extratimebefore') ?? get_config('mod_bookit', 'extratimebefore'),
            $record->extratimeafter ?? $room?->get('extratimeafter') ?? get_config('mod_bookit', 'extratimeafter'),
            $record->refcourseid ?? null,
            $record->usercreated ?? null,
            $record->usermodified ?? null,
            $record->timecreated ?? null,
            $record->timemodified ?? null,
            $record->resources ?? [],
            $record->totalparticipantsamount ?? null,
            isset($record->bookitid) ? (int)$record->bookitid : null,
        );
    }

    /**
     * Save this event to the database (insert or update).
     *
     * @param int|null $userid Optionally override the user performing the save.
     * @return void
     * @throws dml_exception
     */
    final public function save(?int $userid = null): void {
        global $DB, $USER;

        $uid = (int)($userid ?? $USER->id);
        // Last editor is always the actor performing this save.
        $this->usermodified = $uid;

        if (empty($this->id)) {
            // INSERT: set creator now if not provided.
            $this->usercreated = $this->usercreated ?? $uid;
        } else if (empty($this->usercreated)) {
            // UPDATE: preserve existing creator from DB so we never clobber it with null/0.
            $existing = $DB->get_field('bookit_event', 'usercreated', ['id' => $this->id]);
            if ($existing) {
                $this->usercreated = (int)$existing;
            }
        }
        $this->timecreated  ??= time();
        $this->timemodified  = time();
        $this->bookingstatus ??= 0;

        // Clone for main table, strip resources.
        $data     = clone $this;
        $mappings = $data->resources;
        unset($data->resources);

        if (!empty($this->id)) {
            $DB->update_record('bookit_event', $data);

            // Preserve existing resource statuses so that re-saving the booking
            // form does not reset checklist progress that was already set.
            $existingrows = $DB->get_records(
                'bookit_event_resource',
                ['eventid' => $this->id],
                '',
                'resourceid, status'
            );
            $existingstatuses = [];
            foreach ($existingrows as $row) {
                $existingstatuses[(int)$row->resourceid] = $row->status;
            }

            // Build the new resource-id set so we can remove de-selected ones.
            $newresourceids = array_map(fn($m) => (int)$m->resourceid, $mappings);

            // Delete only rows for resources no longer in the mapping.
            foreach ($existingrows as $row) {
                if (!in_array((int)$row->resourceid, $newresourceids, true)) {
                    $DB->delete_records('bookit_event_resource', [
                        'eventid'    => $this->id,
                        'resourceid' => (int)$row->resourceid,
                    ]);
                }
            }
        } else {
            $this->id = $DB->insert_record('bookit_event', $data);
            $existingstatuses = [];
        }

        $time = time();
        foreach ($mappings as $mapping) {
            $rid = (int)$mapping->resourceid;
            if (isset($existingstatuses[$rid])) {
                // Resource already existed — update amount, keep status.
                $DB->set_field_select(
                    'bookit_event_resource',
                    'amount',
                    $mapping->amount,
                    'eventid = :eventid AND resourceid = :resourceid',
                    ['eventid' => $this->id, 'resourceid' => $rid]
                );
                $DB->set_field_select(
                    'bookit_event_resource',
                    'timemodified',
                    $time,
                    'eventid = :eventid AND resourceid = :resourceid',
                    ['eventid' => $this->id, 'resourceid' => $rid]
                );
            } else {
                // New resource — insert with REQUESTED status.
                $DB->insert_record('bookit_event_resource', [
                        'eventid'      => $this->id,
                        'resourceid'   => $rid,
                        'amount'       => $mapping->amount,
                        'status'       => bookit_resource_status::REQUESTED->value,
                        'usermodified' => $this->usermodified,
                        'timecreated'  => $time,
                        'timemodified' => $time,
                ]);
            }
        }
    }
}
