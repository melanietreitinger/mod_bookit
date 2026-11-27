// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Booking and resource status controls.
 *
 * @module     mod_bookit/overview/booking_status_dropdown
 * @copyright  2026 ssystems GmbH <oss@ssystems.de>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import Ajax from 'core/ajax';
import {saveCancelPromise, exception} from 'core/notification';
import {get_strings as getStrings} from 'core/str';

const BOOKING_STATUS_SELECTOR = 'select[data-action="update-booking-status"]';
const RESOURCE_STATUS_SELECTOR = 'select[data-action="update-status"]';
const RESOURCE_NOTE_SAVE_SELECTOR = 'button[data-action="save-resource-status-note"]';
const RESOURCE_ROW_SELECTOR = '[data-region="event-resources-checklist-item-row"]';
const CANCEL_OVERVIEW_SELECTOR = 'button[data-action="cancel-booking-from-overview"]';
const REACTIVATE_OVERVIEW_SELECTOR = 'button[data-action="reactivate-booking-from-overview"]';

/**
 * Apply configured status colours.
 *
 * @param {HTMLSelectElement} select
 */
const applyColor = (select) => {
    const option = select.options[select.selectedIndex];
    const background = option?.dataset.bg || '#ffffff';
    const foreground = option?.dataset.fg || '#000000';
    select.style.backgroundColor = background;
    select.style.color = foreground;
    const cell = select.closest('td');
    if (cell) {
        cell.style.backgroundColor = background;
    }
};

/**
 * Resolve the canonical overview tab for an action.
 *
 * @param {HTMLElement} element
 * @returns {string}
 */
const resolveActiveTab = (element) => {
    if (element.dataset.tab) {
        return element.dataset.tab;
    }
    return new URL(window.location.href).searchParams.get('tab') || 'myevents';
};

/**
 * Write a booking status and navigate to the canonical server-rendered table.
 *
 * @param {HTMLElement} control
 * @param {number} status
 * @returns {Promise<void>}
 */
const updateBookingStatus = (control, status) => {
    control.disabled = true;
    return Ajax.call([{
        methodname: 'mod_bookit_update_event_booking_status',
        args: {
            cmid: Number(control.dataset.cmid || 0),
            eventid: Number(control.dataset.eventid || 0),
            status,
            tab: resolveActiveTab(control),
        },
    }])[0].then((response) => {
        window.location.assign(response.redirecturl);
        return null;
    }).catch((error) => {
        control.disabled = false;
        exception(error);
    });
};

/**
 * Show the note field for statuses that have one and label it for the given status.
 *
 * @param {HTMLElement|null} row Resource row
 * @param {string} status Saved resource status
 * @param {string} note Saved note or reason
 */
const syncResourceNote = (row, status, note) => {
    const region = row?.querySelector('[data-region="resource-status-note"]');
    if (!region) {
        return;
    }
    const labels = {inprogress: region.dataset.labelInprogress, rejected: region.dataset.labelRejected};
    region.classList.toggle('d-none', !(status in labels));
    region.querySelector('[data-region="resource-status-note-label"]').textContent = labels[status] || '';
    region.querySelector('[data-region="resource-status-note-input"]').value = note;
    region.querySelector('[data-region="resource-status-note-saved"]').classList.add('d-none');
};

/**
 * Save the note or reason of a resource without changing its status.
 *
 * @param {HTMLButtonElement} button
 */
const saveResourceNote = (button) => {
    const row = button.closest(RESOURCE_ROW_SELECTOR);
    const select = row?.querySelector(RESOURCE_STATUS_SELECTOR);
    const region = button.closest('[data-region="resource-status-note"]');
    const input = region?.querySelector('[data-region="resource-status-note-input"]');
    if (!row || !select || !input) {
        return;
    }
    button.disabled = true;
    Ajax.call([{
        methodname: 'mod_bookit_update_event_resource_status',
        args: {
            cmid: Number(select.dataset.cmid || 0),
            eventid: Number(select.dataset.eventid || 0),
            resourceid: Number(row.dataset.itemResourceid || 0),
            status: row.dataset.itemStatus || select.value,
            note: input.value,
        },
    }])[0].then((response) => {
        input.value = response.note;
        region.querySelector('[data-region="resource-status-note-saved"]').classList.remove('d-none');
        button.disabled = false;
        return null;
    }).catch((error) => {
        button.disabled = false;
        exception(error);
    });
};

/**
 * Persist a resource status change.
 *
 * @param {HTMLSelectElement} select
 */
const updateResourceStatus = (select) => {
    const row = select.closest(RESOURCE_ROW_SELECTOR);
    const previous = row?.dataset.itemStatus || select.value;
    select.disabled = true;
    Ajax.call([{
        methodname: 'mod_bookit_update_event_resource_status',
        args: {
            cmid: Number(select.dataset.cmid || 0),
            eventid: Number(select.dataset.eventid || 0),
            resourceid: Number(row?.dataset.itemResourceid || 0),
            status: select.value,
        },
    }])[0].then((response) => {
        applyColor(select);
        select.disabled = false;
        // A status change drops the previous note on the server, so the field starts empty.
        syncResourceNote(row, select.value, response.note);
        if (row) {
            row.dataset.itemStatus = select.value;
            row.dispatchEvent(new CustomEvent('bookit-resource-status-saved', {
                bubbles: true,
                detail: {status: select.value, itemid: Number(row.dataset.itemid || 0)},
            }));
        }
        return null;
    }).catch((error) => {
        select.value = previous;
        applyColor(select);
        select.disabled = false;
        exception(error);
    });
};

/**
 * Initialise status controls.
 */
export const init = () => {
    document.querySelectorAll(`${BOOKING_STATUS_SELECTOR}, ${RESOURCE_STATUS_SELECTOR}`).forEach(applyColor);

    document.addEventListener('change', (event) => {
        const resource = event.target.closest(RESOURCE_STATUS_SELECTOR);
        if (resource) {
            updateResourceStatus(resource);
            return;
        }
        const booking = event.target.closest(BOOKING_STATUS_SELECTOR);
        if (booking) {
            updateBookingStatus(booking, Number(booking.value));
        }
    });

    document.addEventListener('click', (event) => {
        const notebutton = event.target.closest(RESOURCE_NOTE_SAVE_SELECTOR);
        if (notebutton) {
            event.preventDefault();
            saveResourceNote(notebutton);
            return;
        }
        const button = event.target.closest(`${CANCEL_OVERVIEW_SELECTOR}, ${REACTIVATE_OVERVIEW_SELECTOR}`);
        if (!button) {
            return;
        }
        event.preventDefault();
        const reactivate = button.matches(REACTIVATE_OVERVIEW_SELECTOR);
        const strings = reactivate
            ? [
                {key: 'overview_reactivate_booking_confirm', component: 'mod_bookit'},
                {key: 'overview_reactivate_booking_confirm_body', component: 'mod_bookit'},
                {key: 'bookingstatus_action_reactivate', component: 'mod_bookit'},
            ]
            : [
                {key: 'overview_cancel_booking_confirm', component: 'mod_bookit'},
                {key: 'overview_cancel_booking_confirm_body', component: 'mod_bookit'},
                {key: 'overview_cancel_booking', component: 'mod_bookit'},
            ];
        getStrings(strings)
            .then((labels) => saveCancelPromise(labels[0], labels[1], labels[2], {triggerElement: button}))
            .then(() => updateBookingStatus(button, Number(button.dataset.status || 0)))
            .catch((error) => {
                if (!error || error.type === 'modal-save-cancel:cancel') {
                    return null;
                }
                exception(error);
                return null;
            });
    });
};
