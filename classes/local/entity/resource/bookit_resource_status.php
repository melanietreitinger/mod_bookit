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
 * Resource status enum for bookit event resources.
 *
 * @package     mod_bookit
 * @copyright   2026 ssystems GmbH <oss@ssystems.de>
 * @author      Andreas Rosenthal
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_bookit\local\entity\resource;

// phpcs:ignore moodle.Commenting.InlineComment.DocBlock
/**
 * Resource status enum for bookit event resources.
 *
 * @package     mod_bookit
 * @copyright   2026 ssystems GmbH <oss@ssystems.de>
 * @author      Andreas Rosenthal
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
enum bookit_resource_status: string {
    case REQUESTED  = 'requested';
    case CONFIRMED  = 'confirmed';
    case INPROGRESS = 'inprogress';
    case REJECTED   = 'rejected';

    /**
     * Whether a free-text note (in progress) or reason (rejected) can be stored for this status.
     *
     * @return bool
     */
    public function allows_note(): bool {
        return $this === self::INPROGRESS || $this === self::REJECTED;
    }
}
