import $ from 'jquery';
import * as bootstrap from 'bootstrap';

$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
        'X-Requested-With': 'XMLHttpRequest',
    },
});

function showToast(message, type = 'success') {
    const $container = $('#toastContainer');

    if (! $container.length) {
        return;
    }

    const $toast = $(
        '<div class="toast align-items-center border-0" role="status" aria-live="polite" aria-atomic="true">' +
            '<div class="d-flex">' +
            '<div class="toast-body"></div>' +
            '<button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>' +
            '</div>' +
            '</div>',
    );

    $toast.addClass('text-bg-' + type);
    $toast.find('.toast-body').text(message);
    $container.append($toast);

    const instance = bootstrap.Toast.getOrCreateInstance($toast[0], { delay: 3500 });
    instance.show();
    $toast.on('hidden.bs.toast', () => $toast.remove());
}

window.hbShowToast = showToast;

function setLoading($target, isLoading) {
    if ($target && $target.length) {
        $target.toggleClass('is-loading', isLoading);
    }
}

function serializeForm($form) {
    const data = {};
    $.each($form.serializeArray(), (_, item) => {
        data[item.name] = item.value;
    });

    return data;
}

function clearErrors($form) {
    $form.find('.is-invalid').removeClass('is-invalid');
    $form.find('[data-error-for]').text('');
    $form.find('.form-error-summary').addClass('d-none').text('');
}

function showErrors($form, errors) {
    let count = 0;

    Object.entries(errors || {}).forEach(([field, messages]) => {
        const message = Array.isArray(messages) ? messages[0] : messages;
        $form.find('[name="' + field + '"]').addClass('is-invalid');
        $form.find('[data-error-for="' + field + '"]').text(message);
        count++;
    });

    if (count > 0) {
        $form.find('.form-error-summary').removeClass('d-none').text('Please correct the highlighted fields.');
    }
}

function refreshTable($container) {
    if (! $container || ! $container.length) {
        return;
    }

    const url = $container.data('refresh-url');    const filterSelector = $container.data('filter-form');
    const $filter = filterSelector ? $(filterSelector) : $();

    if (! url) {
        return;
    }

    setLoading($container, true);

    $.ajax({
        url,
        method: 'GET',
        data: $filter.length ? serializeForm($filter) : {},
        dataType: 'html',
    })
        .done((html) => {
            $container.html(html);
        })
        .fail(() => {
            showToast('Unable to refresh the list. Please try again.', 'danger');
        })
        .always(() => {
            setLoading($container, false);
        });
}

window.hbRefresh = refreshTable;

$(document).on('submit', '[data-filter-form]', function (event) {
    event.preventDefault();
    const $form = $(this);
    refreshTable($($form.data('target')));
});

$(document).on('change', '[data-filter-form] select', function () {
    $(this).closest('[data-filter-form]').trigger('submit');
});

$(document).on('click', '.admin-shell .ajax-target .pagination a', function (event) {
    event.preventDefault();
    const $link = $(this);
    const $container = $link.closest('.ajax-target');

    setLoading($container, true);

    $.ajax({
        url: $link.attr('href'),
        method: 'GET',
        dataType: 'html',
    })
        .done((html) => {
            $container.html(html);
        })
        .fail(() => {
            showToast('Unable to load that page.', 'danger');
        })
        .always(() => {
            setLoading($container, false);
        });
});

$(document).on('submit', 'form[data-ajax-form]', function (event) {
    event.preventDefault();

    const form = this;
    const $form = $(form);
    const $button = $form.find('[type="submit"]').first();
    const originalButton = $button.html();

    clearErrors($form);
    $button.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Saving...');

    $.ajax({
        url: $form.attr('action'),
        method: $form.attr('method') || 'POST',
        data: new FormData(form),
        processData: false,
        contentType: false,
        dataType: 'json',
    })
        .done((data) => {
            showToast(data.message || 'Saved successfully.', 'success');

            const redirect = data.redirect || $form.data('redirect');

            if (redirect) {
                window.location.href = redirect;

                return;
            }

            const $target = $($form.data('refresh-target'));

            if ($target.length) {
                refreshTable($target);
            }

            const collapseElement = $form.closest('.collapse')[0];

            if (collapseElement) {
                bootstrap.Collapse.getOrCreateInstance(collapseElement).hide();
            }

            const modalElement = $form.closest('.modal')[0];

            if (modalElement) {
                bootstrap.Modal.getOrCreateInstance(modalElement).hide();
            }

            if ($form.data('reset') !== false) {
                form.reset();
            }
        })
        .fail((xhr) => {
            if (xhr.status === 422) {
                showErrors($form, xhr.responseJSON?.errors);
                showToast(xhr.responseJSON?.message || 'Please review the highlighted fields.', 'danger');
            } else if (xhr.status === 419) {
                showToast('Your session expired. Refresh the page and try again.', 'danger');
            } else {
                showToast(xhr.responseJSON?.message || 'Something went wrong. Please try again.', 'danger');
            }
        })
        .always(() => {
            $button.prop('disabled', false).html(originalButton);
        });
});

$(document).on('click', '[data-toggle-url]', function () {
    const $button = $(this);
    const $container = $button.closest('.ajax-target');
    const originalButton = $button.html();

    $button.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');

    $.ajax({
        url: $button.data('toggle-url'),
        method: 'PATCH',
    })
        .done((data) => {
            showToast(data.message || 'Status updated.', 'success');
            refreshTable($container);
        })
        .fail((xhr) => {
            showToast(xhr.responseJSON?.message || 'Unable to update the status.', 'danger');
        })
        .always(() => {
            $button.prop('disabled', false).html(originalButton);
        });
});

$(document).on('click', '[data-edit-category]', function () {
    const $button = $(this);
    const $form = $('#categoryEditForm');

    $form.attr('action', $button.data('update-url'));
    $form.find('[name="name"]').val($button.data('name'));
    $form.find('[name="description"]').val($button.data('description') || '');
    $form.find('[name="sort_order"]').val($button.data('sort-order'));
    $form.find('[name="is_active"]').prop('checked', Number($button.data('is-active')) === 1);
    clearErrors($form);

    bootstrap.Modal.getOrCreateInstance(document.getElementById('categoryEditModal')).show();
});

$(document).on('click', '[data-confirm-delete]', function () {
    const $button = $(this);
    const modalElement = document.getElementById('confirmActionModal');

    $('#confirmActionMessage').text($button.data('confirm-message') || 'This action cannot be undone.');
    $('#confirmActionButton')
        .data('delete-url', $button.data('delete-url'))
        .data('refresh-target', $button.data('refresh-target'));

    bootstrap.Modal.getOrCreateInstance(modalElement).show();
});

$(document).on('click', '#confirmActionButton', function () {
    const $button = $(this);
    const $target = $($button.data('refresh-target'));
    const originalButton = $button.html();

    $button.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Deleting...');

    $.ajax({
        url: $button.data('delete-url'),
        method: 'DELETE',
    })
        .done((data) => {
            showToast(data.message || 'Deleted successfully.', 'success');
            bootstrap.Modal.getOrCreateInstance(document.getElementById('confirmActionModal')).hide();
            refreshTable($target);
        })
        .fail((xhr) => {
            showToast(xhr.responseJSON?.message || 'Unable to delete this record.', 'danger');
        })
        .always(() => {
            $button.prop('disabled', false).html(originalButton);
        });
});

$(document).on('change', 'input[type="file"][data-image-input]', function () {
    const file = this.files?.[0];
    const $preview = $($(this).data('preview'));

    if (! file || ! $preview.length) {
        return;
    }

    const reader = new FileReader();
    reader.onload = (event) => {
        $preview.attr('src', event.target.result).removeClass('d-none');
    };
    reader.readAsDataURL(file);
});
