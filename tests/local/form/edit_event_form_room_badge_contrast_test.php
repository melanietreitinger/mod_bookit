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
 * Tests for the room badges next to the resources of the booking form.
 *
 * @package     mod_bookit
 * @category    test
 * @copyright   2026 ssystems GmbH <oss@ssystems.de>
 * @author      Andreas Rosenthal
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_bookit\local\form;

use advanced_testcase;
use mod_bookit\form\edit_event_form;
use mod_bookit\local\install_helper;
use mod_bookit\local\manager\resource_manager;

/**
 * Room shortnames next to a resource stay readable on light and dark room colours.
 *
 * @covers \mod_bookit\local\manager\resource_manager::get_resource_rooms
 * @covers \mod_bookit\form\edit_event_form
 * @runTestsInSeparateProcesses
 */
final class edit_event_form_room_badge_contrast_test extends advanced_testcase {
    /** @var int Resource that is assigned to a light, a dark and an uncoloured room. */
    private int $resourceid;

    /**
     * Create three rooms and one resource that is available in all of them.
     *
     * @return void
     */
    protected function setUp(): void {
        global $DB;

        parent::setUp();
        $this->resetAfterTest(true);
        $this->setAdminUser();
        set_config(install_helper::CONFIG_RESOURCES_ENABLED, 1, 'mod_bookit');

        /** @var \mod_bookit_generator $generator */
        $generator = $this->getDataGenerator()->get_plugin_generator('mod_bookit');
        $generator->create_room(['name' => 'Light room', 'shortname' => 'LIGHT', 'eventcolor' => '#ffff99']);
        $generator->create_room(['name' => 'Dark room', 'shortname' => 'DARK', 'eventcolor' => '#111111']);
        $plainid = $generator->create_room(['name' => 'Plain room', 'shortname' => 'PLAIN']);
        $DB->set_field('bookit_room', 'eventcolor', '', ['id' => $plainid]);

        $generator->create_resource_category(['name' => 'Contrast']);
        $this->resourceid = $generator->create_resource([
            'name' => 'Contrast camera',
            'category_name' => 'Contrast',
            'amount' => 2,
            'rooms' => 'Light room, Dark room, Plain room',
        ]);
    }

    /**
     * The room data of a resource carries a text colour that fits the room colour.
     *
     * @return void
     */
    public function test_resource_rooms_carry_a_readable_text_colour(): void {
        $rooms = [];
        foreach (resource_manager::get_resource_rooms()[$this->resourceid] as $room) {
            $rooms[$room['shortname']] = $room;
        }

        $this->assertSame('#000', $rooms['LIGHT']['textcolor']);
        $this->assertSame('#fff', $rooms['DARK']['textcolor']);
        // A room without a colour is shown on the grey fallback colour.
        $this->assertSame('#6c757d', $rooms['PLAIN']['color']);
        $this->assertSame('#fff', $rooms['PLAIN']['textcolor']);
    }

    /**
     * The booking form prints each room badge with the text colour that fits its background.
     *
     * @return void
     */
    public function test_booking_form_prints_room_badges_with_matching_text_colour(): void {
        $course = $this->getDataGenerator()->create_course();
        $bookit = $this->getDataGenerator()->create_module('bookit', ['course' => $course->id]);

        $form = new edit_event_form(null, null, 'post', '', [], true, ['cmid' => $bookit->cmid], true);
        $form->set_data_for_dynamic_submission();
        $html = $form->render();

        $this->assertMatchesRegularExpression(
            '/background-color:#ffff99;color:#000;"[^>]*>LIGHT</',
            $html
        );
        $this->assertMatchesRegularExpression(
            '/background-color:#111111;color:#fff;"[^>]*>DARK</',
            $html
        );
        $this->assertMatchesRegularExpression(
            '/background-color:#6c757d;color:#fff;"[^>]*>PLAIN</',
            $html
        );
    }
}
