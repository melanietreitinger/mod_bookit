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
 * Places the checklist link of the booking form next to the action buttons of its dialogue.
 *
 * The form renders the link as its last element and only for users who may open the checklist
 * of the booking. This module moves it into the dialogue footer, in front of the cancel and
 * save buttons. Outside a dialogue the link stays at the end of the form.
 *
 * @module      mod_bookit/event_form_checklist_button
 * @copyright   2026 ssystems GmbH <oss@ssystems.de>
 * @author      Andreas Rosenthal
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

const SELECTORS = {
    CONTAINER: '[data-region="bookit-event-form-checklist-container"]',
    LINK: '[data-region="bookit-event-form-checklist"]',
    MODAL: '.modal',
    FOOTER: '[data-region="footer"]',
};

/**
 * Move the checklist link of every freshly rendered booking form into its dialogue footer.
 */
export const init = () => {
    document.querySelectorAll(SELECTORS.CONTAINER).forEach((container) => {
        const link = container.querySelector(SELECTORS.LINK);
        const footer = container.closest(SELECTORS.MODAL)?.querySelector(SELECTORS.FOOTER);
        if (!link || !footer) {
            return;
        }

        // The form is rendered again after a failed validation: keep a single link in the footer.
        footer.querySelectorAll(SELECTORS.LINK).forEach((stale) => stale.remove());

        footer.prepend(link);
        container.remove();
    });
};
