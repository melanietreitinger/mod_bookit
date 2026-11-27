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
 * Tests for the file name and the custom logo of the master checklist PDF export.
 *
 * @package     mod_bookit
 * @category    test
 * @copyright   2026 ssystems GmbH <oss@ssystems.de>
 * @author      Andreas Rosenthal
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_bookit\local\manager;

use advanced_testcase;
use mod_bookit\local\entity\masterchecklist\bookit_checklist_master;
use mod_bookit\local\form\masterchecklist\export_checklist_form;

/**
 * The PDF export uses the entered file name and finds the uploaded custom logo.
 *
 * @covers \mod_bookit\local\manager\sharing_manager
 * @covers \mod_bookit\local\form\masterchecklist\export_checklist_form
 */
final class sharing_manager_pdf_export_test extends advanced_testcase {
    /** @var string Pattern of the default file name, which carries date and time. */
    private const DEFAULT_NAME_PATTERN = '/^master_checklist_export_\d{4}-\d{2}-\d{2}_\d{2}-\d{2}-\d{2}\.pdf$/';

    /**
     * Entered file names and the expected download names.
     *
     * @return array[]
     */
    public static function custom_filename_provider(): array {
        return [
            'plain name' => ['exam-checklist', 'exam-checklist.pdf'],
            'extension is not doubled' => ['exam-checklist.pdf', 'exam-checklist.pdf'],
            'upper-case extension' => ['Plan.PDF', 'Plan.pdf'],
            'surrounding spaces' => ['  plan  ', 'plan.pdf'],
            'umlauts stay' => ['Prüfung Sommer', 'Prüfung Sommer.pdf'],
            'path separators are removed' => ['a/b\\c', 'abc.pdf'],
        ];
    }

    /**
     * A custom file name is cleaned and gets exactly one ".pdf" extension.
     *
     * @dataProvider custom_filename_provider
     * @param string $requested
     * @param string $expected
     */
    public function test_custom_filename_is_used(string $requested, string $expected): void {
        $this->assertSame($expected, sharing_manager::get_pdf_export_filename($requested));
    }

    /**
     * Inputs without a usable name.
     *
     * @return array[]
     */
    public static function empty_filename_provider(): array {
        return [
            'empty' => [''],
            'spaces only' => ['   '],
            'extension only' => ['.pdf'],
            'separators only' => ['//'],
        ];
    }

    /**
     * Without a usable name the export falls back to the default name with date and time.
     *
     * @dataProvider empty_filename_provider
     * @param string $requested
     */
    public function test_missing_filename_falls_back_to_default(string $requested): void {
        $this->assertMatchesRegularExpression(
            self::DEFAULT_NAME_PATTERN,
            sharing_manager::get_pdf_export_filename($requested)
        );
    }

    /**
     * Submit the export dialogue and return the download URL it answers with.
     *
     * @param array $fields Submitted form fields.
     * @return \moodle_url
     */
    private function submit_export_form(array $fields): \moodle_url {
        $master = new bookit_checklist_master(null, 'Export master', 'Desc');
        $formdata = array_merge([
            'masterid' => $master->save(),
            'sesskey' => sesskey(),
            '_qf__mod_bookit_local_form_masterchecklist_export_checklist_form' => 1,
        ], $fields);
        $_POST['sesskey'] = $formdata['sesskey'];

        $form = new export_checklist_form(null, null, 'post', '', [], true, $formdata, true);
        $this->assertTrue($form->is_validated());
        $result = $form->process_dynamic_submission();
        $this->assertTrue($result['success']);

        return new \moodle_url($result['downloadurl']);
    }

    /**
     * The export dialogue hands the entered file name on to the PDF download.
     */
    public function test_export_dialogue_passes_the_filename_to_the_pdf_download(): void {
        $this->resetAfterTest(true);
        $this->setAdminUser();

        $url = $this->submit_export_form(['format' => 'pdf', 'pdf_filename' => 'exam-checklist']);

        $this->assertSame('pdf', $url->get_param('format'));
        $this->assertSame('exam-checklist', $url->get_param('filename'));
    }

    /**
     * Without a file name, and for CSV exports, the download URL carries no file name.
     */
    public function test_export_dialogue_sends_no_filename_when_none_applies(): void {
        $this->resetAfterTest(true);
        $this->setAdminUser();

        $this->assertNull($this->submit_export_form(['format' => 'pdf', 'pdf_filename' => ''])->get_param('filename'));
        $this->assertNull(
            $this->submit_export_form(['format' => 'csv', 'pdf_filename' => 'ignored'])->get_param('filename')
        );
    }

    /**
     * Look up the logo the PDF export would use for the given source.
     *
     * @param string $source
     * @return \stored_file|null
     */
    private function get_pdf_logo_file(string $source): ?\stored_file {
        $method = new \ReflectionMethod(sharing_manager::class, 'get_pdf_logo_file');
        $method->setAccessible(true);

        return $method->invoke(null, $source);
    }

    /**
     * The export finds the logo stored by the checklist settings page.
     */
    public function test_custom_logo_is_found_for_the_export(): void {
        $this->resetAfterTest(true);

        $this->assertNull($this->get_pdf_logo_file('custom'));

        get_file_storage()->create_file_from_string([
            'contextid' => \context_system::instance()->id,
            'component' => 'mod_bookit',
            'filearea' => 'pdf_logo_custom',
            'itemid' => 0,
            'filepath' => '/',
            'filename' => 'custom-logo.png',
        ], 'logo content');

        $logo = $this->get_pdf_logo_file('custom');
        $this->assertNotNull($logo);
        $this->assertSame('custom-logo.png', $logo->get_filename());
        $this->assertSame('logo content', $logo->get_content());
    }
}
