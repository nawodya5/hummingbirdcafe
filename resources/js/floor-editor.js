import $ from 'jquery';

function showToast(message, type) {
    if (typeof window.hbShowToast === 'function') {
        window.hbShowToast(message, type);
    }
}

$(document).on('click', '[data-floor-edit]', function () {
    const $button = $(this);
    const $form = $('#floorEditForm');

    if (! $form.length) {
        return;
    }

    $form.attr('action', $button.data('update-url'));
    $form.find('[name="name"]').val($button.data('name'));
    $form.find('[name="description"]').val($button.data('description') || '');
    $form.find('[name="is_active"]').prop('checked', Number($button.data('active')) === 1);
    $form.find('.is-invalid').removeClass('is-invalid');
    $form.find('[data-error-for]').text('');
    $form.find('.form-error-summary').addClass('d-none').text('');

    window.bootstrap.Modal.getOrCreateInstance(document.getElementById('floorEditModal')).show();
});

const root = document.getElementById('floorEditor');

if (root) {
    const stage = document.getElementById('floorStage');
    const markersLayer = document.getElementById('floorMarkers');
    const saveButton = document.getElementById('saveLayoutButton');
    const addButton = document.getElementById('addTableButton');
    const revertButton = document.getElementById('revertLayoutButton');
    const unsavedBadge = document.getElementById('unsavedBadge');
    const errorBox = document.getElementById('floorEditorError');
    const successBox = document.getElementById('floorEditorSuccess');
    const panel = document.getElementById('markerPanel');
    const panelEmpty = document.getElementById('markerPanelEmpty');
    const codeInput = document.getElementById('markerCode');
    const capacityInput = document.getElementById('markerCapacity');
    const shapeInput = document.getElementById('markerShape');
    const xInput = document.getElementById('markerX');
    const yInput = document.getElementById('markerY');
    const activeInput = document.getElementById('markerActive');
    const countLabel = document.getElementById('tableCountLabel');
    const saveStateLabel = document.getElementById('saveStateLabel');
    const imageInput = document.getElementById('floorImageInput');

    let layout = parseLayout(root.dataset.layout);
    let savedLayout = parseLayout(root.dataset.layout);
    let version = Number(root.dataset.version) || 1;
    let deletedIds = [];
    let selectedKey = null;
    let panelSnapshot = null;
    let dirty = false;
    let tempCounter = 0;

    layout.forEach((row) => {
        row._key = keyFor(row);
    });

    savedLayout = cloneRows(layout);
    renderMarkers();
    updateMeta();

    function parseLayout(raw) {
        try {
            const parsed = JSON.parse(raw || '[]');

            return Array.isArray(parsed) ? parsed : [];
        } catch (error) {
            return [];
        }
    }

    function keyFor(row) {
        if (row.id) {
            return 'id-' + row.id;
        }

        tempCounter += 1;

        return 'tmp-' + tempCounter;
    }

    function cloneRows(rows) {
        return JSON.parse(JSON.stringify(rows));
    }

    function rowByKey(key) {
        return layout.find((row) => row._key === key) || null;
    }

    function clamp(value, min, max) {
        return Math.min(max, Math.max(min, value));
    }

    function round(value) {
        return Math.round(value * 100) / 100;
    }

    function setDirty(value) {
        dirty = value;
        saveButton.disabled = ! value;
        unsavedBadge.classList.toggle('d-none', ! value);
        saveStateLabel.textContent = value ? 'Unsaved changes' : 'Saved';
    }

    function showError(message) {
        errorBox.textContent = message;
        errorBox.classList.remove('d-none');
        successBox.classList.add('d-none');
    }

    function clearError() {
        errorBox.textContent = '';
        errorBox.classList.add('d-none');
    }

    function updateMeta() {
        countLabel.textContent = layout.length + (layout.length === 1 ? ' table' : ' tables');
        setDirty(dirty);
    }

    function renderMarkers() {
        markersLayer.innerHTML = '';

        layout.forEach((row) => {
            const marker = document.createElement('button');

            marker.type = 'button';
            marker.className = [
                'table-marker',
                row.shape === 'square' ? 'shape-square' : 'shape-round',
                row.is_active ? 'state-available' : 'is-inactive',
                selectedKey === row._key ? 'is-selected' : '',
            ].filter(Boolean).join(' ');
            marker.style.setProperty('--x', row.x_percent);
            marker.style.setProperty('--y', row.y_percent);
            marker.dataset.key = row._key;
            marker.setAttribute('aria-label', 'Table ' + row.code + ', seats ' + row.capacity);

            const code = document.createElement('span');
            code.className = 'table-marker__code';
            code.textContent = row.code || '?';

            const cap = document.createElement('span');
            cap.className = 'table-marker__cap';
            cap.textContent = row.capacity;

            marker.appendChild(code);
            marker.appendChild(cap);
            markersLayer.appendChild(marker);

            marker.addEventListener('pointerdown', (event) => startDrag(event, row._key, marker));
            marker.addEventListener('click', () => selectMarker(row._key));
            marker.addEventListener('keydown', (event) => handleMarkerKey(event, row._key));
        });

        updateMeta();
    }

    function renderMarker(row) {
        const marker = markersLayer.querySelector('[data-key="' + row._key + '"]');

        if (! marker) {
            return;
        }

        marker.style.setProperty('--x', row.x_percent);
        marker.style.setProperty('--y', row.y_percent);
        marker.classList.toggle('shape-square', row.shape === 'square');
        marker.classList.toggle('shape-round', row.shape !== 'square');
        marker.classList.toggle('state-available', row.is_active);
        marker.classList.toggle('is-inactive', ! row.is_active);
        marker.querySelector('.table-marker__code').textContent = row.code || '?';
        marker.querySelector('.table-marker__cap').textContent = row.capacity;
        marker.setAttribute('aria-label', 'Table ' + row.code + ', seats ' + row.capacity);
    }

    function selectMarker(key) {
        selectedKey = key;

        markersLayer.querySelectorAll('.table-marker').forEach((marker) => {
            marker.classList.toggle('is-selected', marker.dataset.key === key);
        });

        const row = rowByKey(key);

        if (! row) {
            panel.classList.add('d-none');
            panelEmpty.classList.remove('d-none');

            return;
        }

        panel.classList.remove('d-none');
        panelEmpty.classList.add('d-none');
        codeInput.value = row.code;
        capacityInput.value = row.capacity;
        shapeInput.value = row.shape;
        xInput.value = row.x_percent;
        yInput.value = row.y_percent;
        activeInput.checked = Boolean(row.is_active);
        clearFieldErrors();
        panelSnapshot = { key, row: JSON.parse(JSON.stringify(row)) };
    }

    function clearSelection() {
        selectedKey = null;
        panelSnapshot = null;
        panel.classList.add('d-none');
        panelEmpty.classList.remove('d-none');

        markersLayer.querySelectorAll('.table-marker').forEach((marker) => {
            marker.classList.remove('is-selected');
        });
    }

    function clearFieldErrors() {
        [codeInput, capacityInput].forEach((input) => input.classList.remove('is-invalid'));
        document.getElementById('markerCodeError').textContent = '';
        document.getElementById('markerCapacityError').textContent = '';
    }

    function startDrag(event, key, marker) {
        if (event.button !== 0 && event.pointerType === 'mouse') {
            return;
        }

        selectMarker(key);

        const row = rowByKey(key);

        if (! row) {
            return;
        }

        const rect = stage.getBoundingClientRect();
        const startX = event.clientX;
        const startY = event.clientY;
        let moved = false;

        marker.setPointerCapture(event.pointerId);
        marker.classList.add('is-dragging');

        const onMove = (moveEvent) => {
            if (! moved && Math.abs(moveEvent.clientX - startX) < 3 && Math.abs(moveEvent.clientY - startY) < 3) {
                return;
            }

            moved = true;

            let x = ((moveEvent.clientX - rect.left) / rect.width) * 100;
            let y = ((moveEvent.clientY - rect.top) / rect.height) * 100;

            if (moveEvent.shiftKey) {
                x = Math.round(x * 2) / 2;
                y = Math.round(y * 2) / 2;
            }

            row.x_percent = round(clamp(x, 0, 100));
            row.y_percent = round(clamp(y, 0, 100));
            marker.style.setProperty('--x', row.x_percent);
            marker.style.setProperty('--y', row.y_percent);
            xInput.value = row.x_percent;
            yInput.value = row.y_percent;
            setDirty(true);
        };

        const onUp = () => {
            marker.classList.remove('is-dragging');
            marker.removeEventListener('pointermove', onMove);
            marker.removeEventListener('pointerup', onUp);
            marker.removeEventListener('pointercancel', onUp);

            if (moved) {
                setDirty(true);
            }
        };

        marker.addEventListener('pointermove', onMove);
        marker.addEventListener('pointerup', onUp);
        marker.addEventListener('pointercancel', onUp);

        event.preventDefault();
    }

    function handleMarkerKey(event, key) {
        const row = rowByKey(key);

        if (! row) {
            return;
        }

        const step = event.shiftKey ? 2 : 0.5;
        let handled = true;

        switch (event.key) {
            case 'ArrowLeft':
                row.x_percent = round(clamp(row.x_percent - step, 0, 100));
                break;
            case 'ArrowRight':
                row.x_percent = round(clamp(row.x_percent + step, 0, 100));
                break;
            case 'ArrowUp':
                row.y_percent = round(clamp(row.y_percent - step, 0, 100));
                break;
            case 'ArrowDown':
                row.y_percent = round(clamp(row.y_percent + step, 0, 100));
                break;
            case 'Enter':
                selectMarker(key);
                codeInput.focus();
                break;
            case 'Delete':
                deleteSelected();
                break;
            default:
                handled = false;
        }

        if (handled) {
            event.preventDefault();

            if (event.key !== 'Enter' && event.key !== 'Delete') {
                renderMarker(row);
                xInput.value = row.x_percent;
                yInput.value = row.y_percent;
                setDirty(true);
            }
        }
    }

    function validateRow(row) {
        const code = String(codeInput.value || '').trim();
        const capacity = Number(capacityInput.value);

        clearFieldErrors();

        if (code === '') {
            codeInput.classList.add('is-invalid');
            document.getElementById('markerCodeError').textContent = 'Enter a table code.';

            return false;
        }

        const duplicate = layout.some((other) => other._key !== row._key && other.code.toLowerCase() === code.toLowerCase());

        if (duplicate) {
            codeInput.classList.add('is-invalid');
            document.getElementById('markerCodeError').textContent = 'This code is already used on this floor.';

            return false;
        }

        if (! Number.isInteger(capacity) || capacity < 1 || capacity > 30) {
            capacityInput.classList.add('is-invalid');
            document.getElementById('markerCapacityError').textContent = 'Seats must be a whole number from 1 to 30.';

            return false;
        }

        return true;
    }

    addButton.addEventListener('click', () => {
        const used = layout.map((row) => row.code);
        let number = 1;

        while (used.includes('T' + number)) {
            number += 1;
        }

        const row = {
            id: null,
            _key: 'tmp-new-' + Date.now(),
            code: 'T' + number,
            capacity: 2,
            shape: 'round',
            x_percent: round(clamp(50 + (layout.length % 5) * 3, 0, 100)),
            y_percent: round(clamp(50 + (layout.length % 5) * 3, 0, 100)),
            is_active: true,
        };

        layout.push(row);
        renderMarkers();
        selectMarker(row._key);
        setDirty(true);
        codeInput.focus();
        codeInput.select();
    });

    document.getElementById('applyMarkerButton').addEventListener('click', () => {
        const row = rowByKey(selectedKey);

        if (! row || ! validateRow(row)) {
            return;
        }

        row.code = String(codeInput.value).trim();
        row.capacity = Number(capacityInput.value);
        row.shape = shapeInput.value;
        row.x_percent = round(clamp(Number(xInput.value), 0, 100));
        row.y_percent = round(clamp(Number(yInput.value), 0, 100));
        row.is_active = activeInput.checked;

        renderMarker(row);
        setDirty(true);
        panelSnapshot = { key: row._key, row: JSON.parse(JSON.stringify(row)) };
        showToast('Table updated in the draft.', 'success');
    });

    document.getElementById('revertMarkerButton').addEventListener('click', () => {
        if (! panelSnapshot) {
            return;
        }

        const row = rowByKey(panelSnapshot.key);

        if (! row) {
            return;
        }

        Object.assign(row, JSON.parse(JSON.stringify(panelSnapshot.row)));
        renderMarker(row);
        selectMarker(row._key);
        setDirty(true);
    });

    function deleteSelected() {
        const row = rowByKey(selectedKey);

        if (! row) {
            return;
        }

        if (! window.confirm('Delete table ' + row.code + ' from this layout?')) {
            return;
        }

        if (row.id) {
            deletedIds.push(row.id);
        }

        layout = layout.filter((item) => item._key !== row._key);
        clearSelection();
        renderMarkers();
        setDirty(true);
    }

    document.getElementById('deleteMarkerButton').addEventListener('click', deleteSelected);

    saveButton.addEventListener('click', () => {
        clearError();
        successBox.classList.add('d-none');

        for (const row of layout) {
            if (! row.code || row.code.trim() === '') {
                selectMarker(row._key);
                codeInput.classList.add('is-invalid');
                document.getElementById('markerCodeError').textContent = 'Enter a table code.';
                showError('Every table needs a code before saving.');

                return;
            }

            const capacity = Number(row.capacity);

            if (! Number.isInteger(capacity) || capacity < 1 || capacity > 30) {
                selectMarker(row._key);
                showError('Table ' + row.code + ' needs a seat count from 1 to 30.');

                return;
            }
        }

        const codes = layout.map((row) => row.code.toLowerCase());

        if (new Set(codes).size !== codes.length) {
            showError('Table codes must be unique on this floor.');

            return;
        }

        saveButton.disabled = true;

        $.ajax({
            url: root.dataset.saveUrl,
            method: 'PUT',
            contentType: 'application/json',
            dataType: 'json',
            data: JSON.stringify({
                layout_version: version,
                tables: layout.map((row) => ({
                    id: row.id || null,
                    code: row.code,
                    capacity: Number(row.capacity),
                    shape: row.shape,
                    x_percent: Number(row.x_percent),
                    y_percent: Number(row.y_percent),
                    is_active: Boolean(row.is_active),
                })),
                deleted_table_ids: deletedIds,
            }),
        })
            .done((response) => {
                version = response.data.layout_version;
                layout = response.data.tables.map((row) => ({ ...row, _key: keyFor(row) }));
                savedLayout = cloneRows(layout);
                deletedIds = [];
                selectMarker(layout.length ? layout[0]._key : null);
                renderMarkers();
                setDirty(false);
                successBox.textContent = response.message || 'Layout saved.';
                successBox.classList.remove('d-none');
                showToast('Layout saved.', 'success');
            })
            .fail((xhr) => {
                const errors = xhr.responseJSON?.errors || {};
                const first = Object.values(errors)[0];
                showError(first ? (Array.isArray(first) ? first[0] : first) : 'Unable to save the layout.');
            })
            .always(() => {
                saveButton.disabled = ! dirty;
            });
    });

    revertButton.addEventListener('click', () => {
        if (! dirty || window.confirm('Discard all unsaved layout changes?')) {
            layout = cloneRows(savedLayout);
            layout.forEach((row) => {
                if (! row._key) {
                    row._key = keyFor(row);
                }
            });
            deletedIds = [];
            clearSelection();
            renderMarkers();
            setDirty(false);
            clearError();
        }
    });

    imageInput.addEventListener('change', () => {
        const file = imageInput.files?.[0];

        if (! file) {
            return;
        }

        const allowed = ['image/jpeg', 'image/png', 'image/webp'];

        if (! allowed.includes(file.type)) {
            showError('Choose a JPG, PNG or WebP image.');

            return;
        }

        if (file.size > 5 * 1024 * 1024) {
            showError('The floor plan must be 5 MB or smaller.');

            return;
        }

        const formData = new FormData();
        formData.append('image', file);

        clearError();

        $.ajax({
            url: root.dataset.imageUrl,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
        })
            .done((response) => {
                let image = document.getElementById('floorStageImage');

                if (! image) {
                    image = document.createElement('img');
                    image.className = 'floor-stage__image';
                    image.id = 'floorStageImage';
                    stage.insertBefore(image, markersLayer);
                }

                image.src = response.data.url;
                image.alt = 'Floor plan for ' + root.dataset.floorName;
                stage.classList.remove('floor-stage--empty');
                document.getElementById('floorStageEmpty')?.remove();

                if (response.data.width && response.data.height) {
                    stage.style.setProperty('--floor-ratio', response.data.width + ' / ' + response.data.height);
                }

                version = response.data.layout_version;
                showToast('Floor plan uploaded.', 'success');
            })
            .fail((xhr) => {
                showError(xhr.responseJSON?.message || 'Unable to upload the floor plan.');
            })
            .always(() => {
                imageInput.value = '';
            });
    });

    window.addEventListener('beforeunload', (event) => {
        if (! dirty) {
            return;
        }

        event.preventDefault();
        event.returnValue = '';
    });

    window.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && dirty) {
            clearSelection();
        }
    });
}
