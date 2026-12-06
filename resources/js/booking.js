import $ from 'jquery';

function showToast(message, type) {
    if (typeof window.hbShowToast === 'function') {
        window.hbShowToast(message, type);
    }
}

function statusVariant(status) {
    if (['confirmed', 'arrived', 'completed'].includes(status)) {
        return 'success';
    }

    if (['pending', 'held'].includes(status)) {
        return 'warning';
    }

    if (['cancelled', 'no_show', 'no-show'].includes(status)) {
        return 'danger';
    }

    return 'neutral';
}

function statusLabel(status) {
    const labels = {
        pending: 'Pending',
        confirmed: 'Confirmed',
        arrived: 'Arrived',
        completed: 'Completed',
        cancelled: 'Cancelled',
        no_show: 'No-show',
    };

    return labels[status] || status;
}

$(document).on('click', '[data-customer-cancel]', function () {
    const $button = $(this);
    const message = $button.data('confirm') || 'Cancel this booking?';

    if (! window.confirm(message)) {
        return;
    }

    $button.prop('disabled', true);

    $.ajax({
        url: $button.data('cancel-url'),
        method: 'PATCH',
        dataType: 'json',
    })
        .done((response) => {
            showToast(response.message || 'Your booking has been cancelled.', 'success');

            const status = response.data?.status || 'cancelled';
            const label = response.data?.status_label || statusLabel(status);
            const variant = response.data?.status_variant || statusVariant(status);

            $('#customerBookingStatus')
                .attr('class', 'status-badge status-' + variant)
                .text(label);

            const $card = $button.closest('[data-booking-card]');
            $card.find('[data-booking-status-badge]')
                .attr('class', 'status-badge status-' + variant)
                .text(label);

            $button.closest('.d-flex, .position-relative').remove();
            $('#bookingCancelWrapper').remove();
            $('#customerBookingMessage')
                .removeClass('d-none')
                .text('This booking has been cancelled. You can book another table any time.');
        })
        .fail((xhr) => {
            showToast(xhr.responseJSON?.message || 'Unable to cancel the booking.', 'danger');
            $button.prop('disabled', false);
        });
});

$(document).on('click', '[data-guest-step]', function () {
    const $input = $('#guestCount');
    const step = Number($(this).data('guest-step'));
    const min = Number($input.attr('min')) || 1;
    const max = Number($input.attr('max')) || 12;
    const next = Math.min(max, Math.max(min, (Number($input.val()) || min) + step));

    $input.val(next).trigger('change');
});

$(document).on('change', '#bookingDate', function () {
    const $form = $('#bookingSearchForm');
    const $select = $('#arrivalTime');
    const url = $form.data('slots-url');

    if (! url) {
        return;
    }

    $select.prop('disabled', true).html('<option value="">Loading times…</option>');

    $.ajax({
        url,
        method: 'GET',
        data: { date: $(this).val() },
        dataType: 'json',
    })
        .done((response) => {
            const slots = response.slots || [];

            if (slots.length === 0) {
                $select.html('<option value="">No times available on this date</option>');
                $('#slotHelp').text('Try another date.');

                return;
            }

            const options = ['<option value="">Choose a time</option>'];
            slots.forEach((slot) => {
                options.push('<option value="' + slot.value + '">' + slot.label + '</option>');
            });

            $select.html(options.join(''));
            $('#slotHelp').text('Times are shown in Sri Lanka time.');
        })
        .fail(() => {
            $select.html('<option value="">Unable to load times</option>');
            $('#slotHelp').text('Please refresh the page and try again.');
        })
        .always(() => {
            $select.prop('disabled', false);
        });
});

function updateSelectionSummary(id, code, capacity, floorName) {
    const $summary = $('#selectionSummary');
    const $empty = $('#selectionEmpty');
    const $continue = $('#bookingContinue');

    if (! id) {
        $summary.addClass('d-none');
        $empty.removeClass('d-none');
        $continue.prop('disabled', true);

        return;
    }

    $('#selectedTableCode').text(code);
    $('#selectedTableFloor').text(floorName);
    $('#selectedTableCapacity').text(capacity);
    $summary.removeClass('d-none');
    $empty.addClass('d-none');
    $continue.prop('disabled', false);
}

function syncTableSelection(id) {
    $('.table-marker').each(function () {
        const $marker = $(this);
        const markerId = String($marker.data('table-choice') || '');
        const selected = markerId !== '' && markerId === String(id);

        $marker.toggleClass('is-selected', selected).attr('aria-pressed', selected ? 'true' : 'false');
    });

    $('input[data-table-radio]').each(function () {
        const $radio = $(this);
        const selected = String($radio.val()) === String(id);

        $radio.prop('checked', selected);

        if (selected) {
            updateSelectionSummary(
                id,
                $radio.data('table-code'),
                $radio.data('table-capacity'),
                $radio.data('table-floor'),
            );
        }
    });

    if (! id) {
        updateSelectionSummary(null);
    }
}

$(document).on('click', '.table-marker', function () {
    const $marker = $(this);
    const id = $marker.data('table-choice');
    const notice = $marker.data('table-reason');

    if (! id) {
        $('#selectionNotice').removeClass('d-none').text(notice || 'That table cannot be selected.');

        return;
    }

    $('#selectionNotice').addClass('d-none').text('');
    syncTableSelection(id);
});

$(document).on('change', 'input[data-table-radio]', function () {
    if ($(this).is(':checked')) {
        $('#selectionNotice').addClass('d-none').text('');
        syncTableSelection($(this).val());
    }
});

$(document).on('submit', 'form[data-confirm-submit]', function (event) {
    if (this.dataset.confirmed === '1') {
        return;
    }

    event.preventDefault();

    const form = this;
    const message = form.dataset.confirmSubmit || 'Are you sure?';
    const modalElement = document.createElement('div');

    modalElement.className = 'modal fade';
    modalElement.tabIndex = -1;
    modalElement.setAttribute('aria-hidden', 'true');
    modalElement.innerHTML =
        '<div class="modal-dialog modal-dialog-centered">' +
        '<div class="modal-content">' +
        '<div class="modal-header"><h2 class="h5 modal-title">Please confirm</h2>' +
        '<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>' +
        '<div class="modal-body"><p class="mb-0"></p></div>' +
        '<div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Go back</button>' +
        '<button type="button" class="btn btn-danger" data-confirm-accept>Confirm</button></div>' +
        '</div></div>';

    modalElement.querySelector('.modal-body p').textContent = message;
    document.body.appendChild(modalElement);

    const modal = window.bootstrap.Modal.getOrCreateInstance(modalElement);

    modalElement.querySelector('[data-confirm-accept]').addEventListener('click', () => {
        form.dataset.confirmed = '1';
        modal.hide();
        form.requestSubmit();
    });

    modalElement.addEventListener('hidden.bs.modal', () => modalElement.remove(), { once: true });
    modal.show();
});

function applyBookingStatus($button, status, reason) {
    const url = $button.data('status-url');

    if (! url) {
        return;
    }

    $button.prop('disabled', true);

    $.ajax({
        url,
        method: 'PATCH',
        data: { status, reason },
        dataType: 'json',
    })
        .done((response) => {
            showToast(response.message || 'Booking updated.', 'success');

            const $container = $button.closest('.ajax-target');

            if ($container.length && typeof window.hbRefresh === 'function') {
                window.hbRefresh($container);
            }
        })
        .fail((xhr) => {
            showToast(xhr.responseJSON?.message || 'Unable to update the booking.', 'danger');
        })
        .always(() => {
            $button.prop('disabled', false);
        });
}

$(document).on('click', '[data-booking-status]', function () {
    const $button = $(this);
    const status = $button.data('status');
    const confirmMessage = $button.data('confirm');

    if (confirmMessage && ! window.confirm(confirmMessage)) {
        return;
    }

    applyBookingStatus($button, status, null);
});

$(document).on('click', '#confirmCancelBooking', function () {
    const $button = $(this);
    const reason = $('#cancelReason').val() || 'Cancelled by admin';

    applyBookingStatus($button, 'cancelled', reason);

    const modalElement = document.getElementById('cancelBookingModal');

    if (modalElement) {
        window.bootstrap.Modal.getOrCreateInstance(modalElement).hide();
    }
});

$(document).on('click', '#assignTableButton', function () {
    const $button = $(this);
    const url = $button.data('assign-url');
    const tableId = $('#assignTableSelect').val();

    $button.prop('disabled', true);

    $.ajax({
        url,
        method: 'PATCH',
        data: { cafe_table_id: tableId },
        dataType: 'json',
    })
        .done((response) => {
            showToast(response.message || 'Booking moved.', 'success');

            const $container = $button.closest('.ajax-target');

            if ($container.length && typeof window.hbRefresh === 'function') {
                window.hbRefresh($container);
            }
        })
        .fail((xhr) => {
            showToast(xhr.responseJSON?.message || 'Unable to move the booking.', 'danger');
        })
        .always(() => {
            $button.prop('disabled', false);
        });
});

$(function () {
    const checked = $('input[data-table-radio]:checked').val();

    if (checked) {
        syncTableSelection(checked);
    } else {
        updateSelectionSummary(null);
    }
});
