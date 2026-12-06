import $ from 'jquery';

function updateMenuMeta(html, data) {
    const $wrapper = $('<div>').html(html);
    const total = $wrapper.find('[data-result-count]').first().attr('data-result-count');

    if (total !== undefined) {
        $('#menuResultCount').text(total + (Number(total) === 1 ? ' item' : ' items'));
    }

    $('.menu-chip').each(function () {
        const $chip = $(this);
        const value = String($chip.data('menu-category') || '');
        const active = value === (data.category || '');

        $chip.toggleClass('active', active).attr('aria-pressed', active ? 'true' : 'false');
    });
}

$(document).on('submit', '#menuFilterForm', function (event) {
    event.preventDefault();

    const $form = $(this);
    const $results = $('#menuResults');
    const data = {};

    $.each($form.serializeArray(), (_, item) => {
        if (item.value !== '') {
            data[item.name] = item.value;
        }
    });

    $results.addClass('is-loading');
    $('#menuFilterError').addClass('d-none').text('');

    $.ajax({
        url: $form.attr('action'),
        method: 'GET',
        data,
        dataType: 'html',
    })
        .done((html) => {
            $results.html(html);
            updateMenuMeta(html, data);

            const query = $.param(data);
            const url = query ? $form.attr('action') + '?' + query : $form.attr('action');
            window.history.replaceState({}, '', url);
        })
        .fail(() => {
            $('#menuFilterError').removeClass('d-none').text('Unable to load the menu right now. Please try again.');
        })
        .always(() => {
            $results.removeClass('is-loading');
        });
});

$(document).on('click', '[data-menu-category]', function () {
    const $chip = $(this);
    const category = String($chip.data('menu-category') || '');

    $('#menuCategory').val(category);
    $('#menuFilterForm').trigger('submit');
});

$(document).on('change', '#menuFilterForm select', function () {
    $(this).closest('form').trigger('submit');
});

$(document).on('click', '#menuResults .pagination a', function (event) {
    event.preventDefault();

    const $results = $('#menuResults');

    $results.addClass('is-loading');

    $.ajax({
        url: $(this).attr('href'),
        method: 'GET',
        dataType: 'html',
    })
        .done((html) => {
            $results.html(html);
            updateMenuMeta(html, { category: $('#menuCategory').val() });
        })
        .fail(() => {
            $('#menuFilterError').removeClass('d-none').text('Unable to load the menu right now. Please try again.');
        })
        .always(() => {
            $results.removeClass('is-loading');
        });
});
