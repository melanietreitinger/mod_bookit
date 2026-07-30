<?php
// This file is part of Moodle - http://moodle.org/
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
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Class for loading/storing institutions from the DB.
 *
 * @package    mod_bookit
 * @copyright  2025 Justus Dieckmann RUB
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_bookit\local\persistent;

use core\persistent;

/**
 * Class for loading/storing rooms from the DB.
 *
 * @package    mod_bookit
 * @copyright  2025 Justus Dieckmann RUB
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class room extends persistent {
    /** Table name for the persistent. */
    const TABLE = 'bookit_room';

    /** Maximum length of room shortname in characters (matches install.xml CHAR(6)). */
    public const SHORTNAME_MAX_LENGTH = 6;

    /** Default shortname for the baseline default room. */
    public const DEFAULT_SHORTNAME = 'DFLT';

    /** @var int Constant for allowing free placement inside slots. */
    const MODE_FREE = 0;
    /** @var int Constant for only allowing events to start at starts of slots. */
    const MODE_SLOTS = 1;
    /** @var int Constant for only begin at the top and going down */
    const MODE_TOP_TO_BOTTOM = 2;

    /** @var int */
    const OVERLAPPING_ALLOW_ALL = 0;
    /** @var int */
    const OVERLAPPING_ALLOW_NON_CONFIRMED = 1;
    /** @var int */
    const OVERLAPPING_ALLOW_NONE = 2;

    /**
     * Return the definition of the properties of this model.
     * @return array
     */
    protected static function define_properties() {
        return [
            'name' => [
                'type' => PARAM_TEXT,
            ],
            'shortname' => [
                'type' => PARAM_TEXT,
                'null' => NULL_ALLOWED,
                'default' => '',
            ],
            'description' => [
                'type' => PARAM_TEXT,
                'null' => NULL_ALLOWED,
            ],
            'location' => [
                'type' => PARAM_TEXT,
            ],
            'eventcolor' => [
                'type' => PARAM_TEXT,
            ],
            'active' => [
                'type' => PARAM_INT,
                'default' => 0,
            ],
            'roommode' => [
                'type' => PARAM_INT,
                'choices' => [
                    self::MODE_FREE,
                    self::MODE_SLOTS,
                    self::MODE_TOP_TO_BOTTOM,
                ],
            ],
            'seats' => [
                'type' => PARAM_INT,
            ],
            'extratimebefore' => [
                'type' => PARAM_INT,
                'default' => null,
                'null' => NULL_ALLOWED,
            ],
            'extratimeafter' => [
                'type' => PARAM_INT,
                'default' => null,
                'null' => NULL_ALLOWED,
            ],
            'preventoverlap' => [
                'type' => PARAM_INT,
                'default' => self::OVERLAPPING_ALLOW_NONE,
                'choices' => [
                    self::OVERLAPPING_ALLOW_ALL,
                    self::OVERLAPPING_ALLOW_NON_CONFIRMED,
                    self::OVERLAPPING_ALLOW_NONE,
                ],
            ],
        ];
    }

    /**
     * Validate shortname length (Unicode-aware characters).
     *
     * @param string|null $value Shortname value.
     * @return true|\lang_string
     */
    protected function validate_shortname($value) {
        if (\core_text::strlen((string) $value) > self::SHORTNAME_MAX_LENGTH) {
            return new \lang_string('error_room_shortname_too_long', 'mod_bookit', self::SHORTNAME_MAX_LENGTH);
        }
        return true;
    }
}
