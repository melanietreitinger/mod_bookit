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
 * Unit tests for the roles assigned to generated default checklist items.
 *
 * @package     mod_bookit
 * @category    test
 * @copyright   2026 ssystems GmbH <oss@ssystems.de>
 * @author      Andreas Rosenthal
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_bookit\local;

use advanced_testcase;
use mod_bookit\local\manager\checklist_manager;

/**
 * Generated default checklist items must only carry roles that may be assigned to checklist items.
 *
 * @covers \mod_bookit\local\install_helper::create_default_checklists
 */
final class install_helper_checklist_roles_test extends advanced_testcase {
    /**
     * Read the role ids of every stored checklist item.
     *
     * @return array[] Lists of integer role ids, one per item.
     */
    private function get_item_roleids(): array {
        global $DB;

        $result = [];
        foreach ($DB->get_records('bookit_checklist_item', null, 'id ASC', 'id, roleids') as $record) {
            $result[] = array_map('intval', json_decode((string)$record->roleids, true) ?? []);
        }
        return $result;
    }

    /**
     * With all five default roles installed, no generated item is assigned to the Observer role.
     *
     * The generator drops one or two roles at random, so it runs several times.
     *
     * @return void
     */
    public function test_generated_items_never_carry_the_observer_role(): void {
        $this->resetAfterTest(true);

        install_helper::import_default_roles_with_report();
        $observerid = checklist_manager::get_observer_role_id();
        $this->assertNotNull($observerid, 'The Observer role must exist for this test to prove anything.');
        $assignableids = array_map(
            static fn($role): int => (int)$role->id,
            checklist_manager::get_assignable_checklist_roles()
        );
        $this->assertCount(4, $assignableids);

        for ($run = 0; $run < 5; $run++) {
            $this->assertTrue(install_helper::create_default_checklists(true, false));
        }

        $items = $this->get_item_roleids();
        $this->assertNotEmpty($items);
        foreach ($items as $roleids) {
            $this->assertNotEmpty($roleids, 'Every generated item needs at least one role.');
            $this->assertNotContains($observerid, $roleids);
            $this->assertSame([], array_values(array_diff($roleids, $assignableids)));
        }
    }

    /**
     * With only two assignable roles next to Observer, every generated item carries exactly these two.
     *
     * @return void
     */
    public function test_generated_items_keep_all_roles_when_only_two_are_assignable(): void {
        $this->resetAfterTest(true);

        $observerid = (int)create_role('Observer', 'bookit_observer', '');
        $expected = [
            (int)create_role('Service team', 'bookit_serviceteam', ''),
            (int)create_role('Examiner', 'bookit_examiner', ''),
        ];
        sort($expected);

        $this->assertTrue(install_helper::create_default_checklists(true, false));

        $items = $this->get_item_roleids();
        $this->assertNotEmpty($items);
        foreach ($items as $roleids) {
            sort($roleids);
            $this->assertNotContains($observerid, $roleids);
            $this->assertSame($expected, $roleids);
        }
    }
}
