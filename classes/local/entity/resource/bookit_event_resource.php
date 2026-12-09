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
 * Event-resource relationship entity.
 *
 * @package     mod_bookit
 * @copyright   2026 ssystems GmbH <oss@ssystems.de>
 * @author      Andreas Rosenthal
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_bookit\local\entity\resource;

/**
 * Event-resource relationship entity.
 *
 * Pure data entity for tracking which resources are used in which events.
 * No business logic or persistence methods.
 */
class bookit_event_resource {
    /** @var int|null Record ID */
    private ?int $id;

    /** @var int Event ID */
    private int $eventid;

    /** @var int Resource ID */
    private int $resourceid;

    /** @var int Amount of resource units used */
    private int $amount;

    /** @var bookit_resource_status Resource status */
    private bookit_resource_status $status;

    /** @var int User who created/modified */
    private int $usermodified;

    /** @var int Creation timestamp */
    private int $timecreated;

    /** @var int Modification timestamp */
    private int $timemodified;

    /** @var string|null Note (in progress) or reason (rejected) for the current status */
    private ?string $statusnote;

    /**
     * Constructor.
     *
     * @param int|null $id Record ID
     * @param int $eventid Event ID
     * @param int $resourceid Resource ID
     * @param int $amount Amount
     * @param bookit_resource_status $status Status
     * @param int $usermodified User ID
     * @param int $timecreated Creation timestamp
     * @param int $timemodified Modification timestamp
     * @param string|null $statusnote Note or reason for the current status
     */
    public function __construct(
        ?int $id = null,
        int $eventid = 0,
        int $resourceid = 0,
        int $amount = 1,
        bookit_resource_status $status = bookit_resource_status::REQUESTED,
        int $usermodified = 0,
        int $timecreated = 0,
        int $timemodified = 0,
        ?string $statusnote = null
    ) {
        $this->id = $id;
        $this->eventid = $eventid;
        $this->resourceid = $resourceid;
        $this->amount = $amount;
        $this->status = $status;
        $this->usermodified = $usermodified;
        $this->timecreated = $timecreated;
        $this->timemodified = $timemodified;
        $this->statusnote = $statusnote;
    }

    /**
     * Create entity from database record.
     *
     * @param \stdClass $record Database record
     * @return self
     */
    public static function from_record(\stdClass $record): self {
        return new self(
            isset($record->id) ? (int)$record->id : null,
            (int)($record->eventid ?? 0),
            (int)($record->resourceid ?? 0),
            (int)($record->amount ?? 1),
            bookit_resource_status::from($record->status ?? 'requested'),
            (int)($record->usermodified ?? 0),
            (int)($record->timecreated ?? 0),
            (int)($record->timemodified ?? 0),
            $record->statusnote ?? null
        );
    }

    /**
     * Get record ID.
     *
     * @return int|null
     */
    public function get_id(): ?int {
        return $this->id;
    }

    /**
     * Set record ID.
     *
     * @param int|null $id
     */
    public function set_id(?int $id): void {
        $this->id = $id;
    }

    /**
     * Get event ID.
     *
     * @return int
     */
    public function get_eventid(): int {
        return $this->eventid;
    }

    /**
     * Set event ID.
     *
     * @param int $eventid
     */
    public function set_eventid(int $eventid): void {
        $this->eventid = $eventid;
    }

    /**
     * Get resource ID.
     *
     * @return int
     */
    public function get_resourceid(): int {
        return $this->resourceid;
    }

    /**
     * Set resource ID.
     *
     * @param int $resourceid
     */
    public function set_resourceid(int $resourceid): void {
        $this->resourceid = $resourceid;
    }

    /**
     * Get amount.
     *
     * @return int
     */
    public function get_amount(): int {
        return $this->amount;
    }

    /**
     * Set amount.
     *
     * @param int $amount
     */
    public function set_amount(int $amount): void {
        $this->amount = $amount;
    }

    /**
     * Get status.
     *
     * @return bookit_resource_status
     */
    public function get_status(): bookit_resource_status {
        return $this->status;
    }

    /**
     * Set status.
     *
     * @param bookit_resource_status $status
     */
    public function set_status(bookit_resource_status $status): void {
        $this->status = $status;
    }

    /**
     * Get the note or reason stored for the current status.
     *
     * @return string|null
     */
    public function get_statusnote(): ?string {
        return $this->statusnote;
    }

    /**
     * Set the note or reason stored for the current status.
     *
     * @param string|null $statusnote
     */
    public function set_statusnote(?string $statusnote): void {
        $this->statusnote = $statusnote;
    }

    /**
     * Get usermodified.
     *
     * @return int
     */
    public function get_usermodified(): int {
        return $this->usermodified;
    }

    /**
     * Set usermodified.
     *
     * @param int $usermodified
     */
    public function set_usermodified(int $usermodified): void {
        $this->usermodified = $usermodified;
    }

    /**
     * Get timecreated.
     *
     * @return int
     */
    public function get_timecreated(): int {
        return $this->timecreated;
    }

    /**
     * Set timecreated.
     *
     * @param int $timecreated
     */
    public function set_timecreated(int $timecreated): void {
        $this->timecreated = $timecreated;
    }

    /**
     * Get timemodified.
     *
     * @return int
     */
    public function get_timemodified(): int {
        return $this->timemodified;
    }

    /**
     * Set timemodified.
     *
     * @param int $timemodified
     */
    public function set_timemodified(int $timemodified): void {
        $this->timemodified = $timemodified;
    }

    /**
     * Annotate event records with the name of their first associated room.
     *
     * Joins bookit_event_resource with bookit_resource and assigns the room
     * name to a 'room' field on each event. Events without an associated
     * resource are left untouched. The "first room" is the resource with the
     * lowest name in lexicographic order, matching the previous SQL behaviour.
     *
     * @param array $events Events keyed by event id.
     * @return array Same events with the 'room' field added where applicable.
     * @throws dml_exception
     */
    public static function annotate_events_with_room(array $events): array {
        global $DB;

        if (empty($events)) {
            return $events;
        }
        $ids = array_keys($events);
        [$insql, $inparams] = $DB->get_in_or_equal($ids, SQL_PARAMS_NAMED);
        $sql = "SELECT er.eventid, MIN(r.name) AS room
                  FROM {bookit_event_resource} er
                  JOIN {bookit_resource} r ON r.id = er.resourceid
                 WHERE er.eventid $insql
              GROUP BY er.eventid";
        foreach ($DB->get_records_sql($sql, $inparams) as $rec) {
            if (isset($events[$rec->eventid])) {
                $events[$rec->eventid]->room = $rec->room ?? '';
            }
        }
        return $events;
    }
}
