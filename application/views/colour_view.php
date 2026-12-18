<!-- ============ PAGE HEADER ============ -->
<div class="customer-header mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center">
        <div>
            <h2 class="fw-bold text-dark mb-1"><i class="bi bi-palette me-2 text-primary"></i>Colour Management
            </h2>
            <p class="text-muted mb-0">Manage colours with availability type.</p>
        </div>
        <button type="button" class="btn btn-sm" data-bs-toggle="modal" style="background: linear-gradient(180deg, #08275a 0%); color: white;" data-bs-target="#addColourModal">
            <i class="bi bi-plus-lg me-2"></i>Add Colour
        </button>
    </div>
</div>

<!-- ============ SEARCH + FILTERS ============ -->
<div class="card bg-white shadow-sm border-0 mb-4">
    <div class="card-body p-3">
        <div class="row g-2 align-items-center">
            <div class="col-lg-5 col-md-12">
                <div class="d-flex align-items-center bg-light rounded px-3 py-2">
                    <i class="bi bi-search text-muted me-2"></i>
                    <input type="text" id="searchColour" class="form-control form-control-sm border-0 bg-transparent ps-0"
                        placeholder="Search by colour name or availability...">
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <select id="filterAvailability" class="form-select form-select-sm">
                    <option value="">All Availability</option>
                    <option value="Available">Available</option>
                    <option value="Not Available">Not Available</option>
                </select>
            </div>
            <div class="col-lg-3 col-md-6"></div>
            <div class="col-lg-1 col-md-12 text-lg-end text-center">
                <button type="button" id="btnResetFilters" class="btn btn-outline-secondary btn-sm w-100">
                    <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ============ DATA TABLE ============ -->
<div class="card bg-white shadow-sm border-0">
    <div class="card-header bg-transparent border-0 py-3 px-4 d-flex justify-content-between align-items-center">
        <span class="text-dark fw-semibold"><i class="bi bi-table me-2 text-muted"></i>Colour Records</span>
        <span class="badge bg-primary text-white" id="colourTableCount">0</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="colourTable">
                <thead class="table-light">
                    <tr>
                        <th class="fw-semibold text-dark">Colour</th>
                        <th class="fw-semibold text-dark">Availability</th>
                        <th class="fw-semibold text-dark" style="display: none;">Created</th>
                        <th class="fw-semibold text-dark text-end">Actions</th>
                    </tr>
                </thead>
                <tbody id="colourTableBody">
                    <?php if (!empty($colours)): ?>
                        <?php foreach ($colours as $col): ?>
                            <?php
                            $attr_search = strtolower(trim(
                                $col->colour_name . ' ' .
                                    $col->colour_availabltity
                            ));
                            $is_available = ($col->colour_availabltity == 'Available');
                            ?>
                            <tr class="colour-row"
                                data-availability="<?php echo htmlspecialchars($col->colour_availabltity); ?>"
                                data-search="<?php echo htmlspecialchars($attr_search); ?>">
                                <td>
                                    <div class="d-flex align-items-center">
                                        <span class="avatar-circle me-2">
                                            <?php echo strtoupper(substr($col->colour_name, 0, 1)); ?>
                                        </span>
                                        <span class="fw-medium text-dark">
                                            <?php echo htmlspecialchars($col->colour_name); ?>
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <span
                                        class="badge bg-<?php echo $is_available ? 'success' : 'secondary'; ?> badge-availability">
                                        <i
                                            class="bi bi-<?php echo $is_available ? 'check-circle-fill' : 'x-circle-fill'; ?> me-1"></i>
                                        <?php echo htmlspecialchars($col->colour_availabltity); ?>
                                    </span>
                                </td>
                                <td style="display: none;">
                                    <span class="text-muted small"><?php echo htmlspecialchars($col->colour_created); ?></span>
                                </td>
                                <td class="text-end">
                                    <button type="button" style="display: none;" class="btn btn-outline-primary btn-sm btn-action me-1"
                                        onclick="openViewColourModal(<?php echo (int) $col->colour_id; ?>)" title="View Details">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <button type="button" class="btn btn-outline-warning btn-sm btn-action me-1"
                                        onclick="openEditColourModal(<?php echo (int) $col->colour_id; ?>)" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <button type="button" class="btn btn-outline-danger btn-sm btn-action"
                                        onclick="openDeleteColourModal(<?php echo (int) $col->colour_id; ?>)" title="Delete">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr class="empty-row">
                            <td colspan="4" class="text-center py-5">
                                <div class="empty-state">
                                    <i class="bi bi-inbox fs-1 text-muted mb-3"></i>
                                    <h5 class="text-muted fw-medium">No colours found</h5>
                                    <p class="text-muted small">Get started by adding your first colour.</p>
                                    <button type="button" class="btn btn-primary mt-3" data-bs-toggle="modal"
                                        data-bs-target="#addColourModal">
                                        <i class="bi bi-plus-lg me-2"></i>Add Colour
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ============ ADD COLOUR MODAL (MULTIPLE INSERT) ============ -->
<div class="modal fade" id="addColourModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-gradient-to-r from-primary to-indigo text-white border-0 pb-3">
                <h5 class="modal-title fw-bold"><i class="bi bi-palette me-2"></i>Add Colour</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form id="addColourForm" method="post" action="<?php echo base_url('colour/add'); ?>" autocomplete="off"
                onsubmit="return submitAddColour(event)">
                <div class="modal-body p-4">
                    <div id="colourRows">
                        <!-- dynamic rows injected by JS -->
                    </div>
                    <div class="mt-2">
                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="addColourRow()">
                            <i class="bi bi-plus-lg me-1"></i>Add Another Row
                        </button>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 bg-light">
                    <button type="button" class="btn btn-outline-secondary btn-lg px-4"
                        data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-lg px-3">
                        <i class="bi bi-save me-2"></i>Save
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============ EDIT COLOUR MODAL ============ -->
<div class="modal fade" id="editColourModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-gradient-to-r from-warning to-orange text-white border-0 pb-3">
                <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Edit Colour</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form id="editColourForm" method="post" action="#" autocomplete="off"
                onsubmit="return submitEditColour(event)">
                <div class="modal-body p-4">
                    <input type="hidden" name="colour_id" id="edit_colour_id">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Colour Name <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-lg" name="colour_name"
                                id="edit_colour_name" maxlength="50" required
                                oninput="this.value = this.value.toUpperCase();">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Colour Availability <span
                                    class="text-danger">*</span></label>
                            <select class="form-select form-control-lg" name="colour_availability"
                                id="edit_colour_availability" required>
                                <option value="Available">Available</option>
                                <option value="Not Available">Not Available</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 bg-light">
                    <button type="button" class="btn btn-outline-secondary btn-lg px-4"
                        data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning btn-lg px-3">
                        <i class="bi bi-check-lg me-2"></i>Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============ VIEW COLOUR MODAL ============ -->
<div class="modal fade" id="viewColourModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-gradient-to-r from-success to-green text-white border-0 pb-3">
                <h5 class="modal-title fw-bold"><i class="bi bi-info-circle me-2"></i>Colour Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="detail-card p-3 bg-light rounded-3 border-0">
                            <label class="form-label fw-semibold text-muted small text-uppercase">Colour Name</label>
                            <p class="fw-bold text-dark mb-0" id="view_colour_name"></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="detail-card p-3 bg-light rounded-3 border-0">
                            <label class="form-label fw-semibold text-muted small text-uppercase">Colour
                                Availability</label>
                            <p class="fw-bold text-dark mb-0" id="view_colour_availability"></p>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="detail-card p-3 bg-light rounded-3 border-0">
                            <label class="form-label fw-semibold text-muted small text-uppercase">Created</label>
                            <p class="fw-bold text-dark mb-0" id="view_colour_created"></p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 p-4 bg-light">
                <button type="button" class="btn btn-outline-secondary btn-lg px-4"
                    data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- ============ CONFIRM DELETE COLOUR MODAL ============ -->
<div class="modal fade" id="confirmDeleteColourModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-body text-center p-4">
                <div class="bg-danger bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                    style="width: 80px; height: 80px;">
                    <i class="bi bi-exclamation-triangle-fill text-danger fs-1"></i>
                </div>
                <h5 class="fw-bold text-dark mb-2">Confirm Delete</h5>
                <p class="text-muted mb-4">Are you sure you want to delete this colour? This action cannot be undone.
                </p>
                <div class="d-flex gap-2 justify-content-center">
                    <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger px-4" id="btnConfirmDeleteColour"
                        onclick="confirmDeleteColourNow()">Delete</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ============ MESSAGE MODAL ============ -->
<div class="modal fade" id="colourMessageModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header pb-3" id="colourMessageModalHeader">
                <h5 class="modal-title fw-bold" id="colourMessageModalTitle">Message</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <p class="mb-0" id="colourMessageModalBody"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary px-4" id="colourMessageModalOkBtn"
                    data-bs-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>

<script>
    var COLOUR_BASE_URL = '<?php echo rtrim(base_url(), "/") . "/"; ?>';

    function showColourBootstrapModal(id) {
        var el = document.getElementById(id);
        if (!el) {
            console.error('Modal not found:', id);
            return;
        }
        if (typeof bootstrap === 'undefined' || !bootstrap.Modal) {
            console.error('Bootstrap JS not loaded — cannot show modal:', id);
            return;
        }
        try {
            bootstrap.Modal.getOrCreateInstance(el).show();
        } catch (err) {
            console.error('showColourBootstrapModal error:', err);
        }
    }

    function hideColourBootstrapModal(id) {
        var el = document.getElementById(id);
        if (!el) return;
        if (typeof bootstrap === 'undefined' || !bootstrap.Modal) return;
        try {
            var inst = bootstrap.Modal.getInstance(el);
            if (inst) inst.hide();
        } catch (err) {
            console.error('hideColourBootstrapModal error:', err);
        }
    }

    var _colourMessageRedirectUrl = null;

    window.showColourMessage = function(type, title, message, redirectUrl) {
        _colourMessageRedirectUrl = redirectUrl || null;
        var header = document.getElementById('colourMessageModalHeader');
        var ttlEl = document.getElementById('colourMessageModalTitle');
        var bodyEl = document.getElementById('colourMessageModalBody');
        var okBtn = document.getElementById('colourMessageModalOkBtn');

        header.className = 'modal-header pb-3';
        if (type === 'success') {
            header.classList.add('bg-success', 'text-white');
            ttlEl.innerHTML = '<i class="bi bi-check-circle-fill me-2"></i>' + (title || 'Success');
            okBtn.className = 'btn btn-success px-4';
        } else if (type === 'error') {
            header.classList.add('bg-danger', 'text-white');
            ttlEl.innerHTML = '<i class="bi bi-exclamation-triangle-fill me-2"></i>' + (title || 'Error');
            okBtn.className = 'btn btn-danger px-4';
        } else if (type === 'warning') {
            header.classList.add('bg-warning', 'text-dark');
            ttlEl.innerHTML = '<i class="bi bi-exclamation-circle-fill me-2"></i>' + (title || 'Warning');
            okBtn.className = 'btn btn-warning px-4';
        } else {
            header.classList.add('bg-primary', 'text-white');
            ttlEl.innerHTML = '<i class="bi bi-info-circle-fill me-2"></i>' + (title || 'Message');
            okBtn.className = 'btn btn-primary px-4';
        }
        bodyEl.innerHTML = message || '';
        showColourBootstrapModal('colourMessageModal');
    };

    document.addEventListener('DOMContentLoaded', function() {
        var modalEl = document.getElementById('colourMessageModal');
        if (!modalEl) return;
        modalEl.addEventListener('hidden.bs.modal', function() {
            if (_colourMessageRedirectUrl) {
                var url = _colourMessageRedirectUrl;
                _colourMessageRedirectUrl = null;
                window.location.replace(url);
            }
        });
    });

    /* ---------- MULTIPLE INSERT: dynamic rows ---------- */
    function addColourRow(nameVal, availVal) {
        var container = document.getElementById('colourRows');
        var row = document.createElement('div');
        row.className = 'row g-2 colour-row-item mb-2';
        row.innerHTML =
            '<div class="col-md-6">' +
            '<input type="text" class="form-control form-control-lg colour-name-input" ' +
            'name="colour_name[]" maxlength="50" placeholder="e.g. RED" ' +
            'value="' + (nameVal ? escapeAttr(nameVal) : '') + '" ' +
            'oninput="this.value = this.value.toUpperCase();">' +
            '</div>' +
            '<div class="col-md-5">' +
            '<select class="form-select form-control-lg colour-avail-input" name="colour_availability[]">' +
            '<option value="">Select Type</option>' +
            '<option value="Available"' + (availVal === 'Available' ? ' selected' : '') + '>Available</option>' +
            '<option value="Not Available"' + (availVal === 'Not Available' ? ' selected' : '') + '>Not Available</option>' +
            '</select>' +
            '</div>' +
            '<div class="col-md-1 d-flex align-items-center">' +
            '<button type="button" class="btn btn-outline-danger btn-sm" onclick="removeColourRow(this)" title="Remove">' +
            '<i class="bi bi-trash3"></i>' +
            '</button>' +
            '</div>';
        container.appendChild(row);
    }

    function escapeAttr(s) {
        return String(s).replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    }

    function removeColourRow(btn) {
        var container = document.getElementById('colourRows');
        if (container.querySelectorAll('.colour-row-item').length <= 1) {
            showColourMessage('warning', 'Cannot Remove', 'At least one colour row is required.');
            return;
        }
        var row = btn.closest('.colour-row-item');
        if (row) row.remove();
    }

    /* ---------- VIEW ---------- */
    function openViewColourModal(id) {
        if (!id) {
            showColourMessage('error', 'Error', 'Invalid colour ID');
            return;
        }
        $.ajax({
            url: COLOUR_BASE_URL + 'colour/view/' + id,
            type: 'GET',
            dataType: 'json',
            cache: false
        }).done(function(res) {
            if (res && res.status === 'success' && res.data) {
                var d = res.data;
                $('#view_colour_name').text(d.colour_name || '');
                $('#view_colour_availability').text(d.colour_availabltity || '');
                $('#view_colour_created').text(d.colour_created || '');
                showColourBootstrapModal('viewColourModal');
            } else {
                showColourMessage('error', 'Error', (res && res.message) ? res.message : 'Unable to fetch details');
            }
        }).fail(function(xhr) {
            console.error('View colour AJAX failed:', xhr.status, xhr.responseText);
            showColourMessage('error', 'Error', 'Server error ' + xhr.status + ' while fetching colour.');
        });
    }

    /* ---------- EDIT ---------- */
    function openEditColourModal(id) {
        if (!id) {
            showColourMessage('error', 'Error', 'Invalid colour ID');
            return;
        }
        $.ajax({
            url: COLOUR_BASE_URL + 'colour/view/' + id,
            type: 'GET',
            dataType: 'json',
            cache: false
        }).done(function(res) {
            if (res && res.status === 'success' && res.data) {
                var d = res.data;
                $('#edit_colour_id').val(d.colour_id);
                $('#edit_colour_name').val(d.colour_name);
                $('#edit_colour_availability').val(d.colour_availabltity);
                showColourBootstrapModal('editColourModal');
            } else {
                showColourMessage('error', 'Error', (res && res.message) ? res.message : 'Unable to fetch details');
            }
        }).fail(function(xhr) {
            console.error('Edit-load colour AJAX failed:', xhr.status, xhr.responseText);
            showColourMessage('error', 'Error', 'Server error ' + xhr.status + ' while loading colour.');
        });
    }

    /* ---------- DELETE ---------- */
    var _colourDeleteId = null;

    function openDeleteColourModal(id) {
        if (!id) {
            showColourMessage('error', 'Error', 'Invalid colour ID');
            return;
        }
        _colourDeleteId = id;
        showColourBootstrapModal('confirmDeleteColourModal');
    }

    function confirmDeleteColourNow() {
        if (!_colourDeleteId) {
            showColourMessage('error', 'Error', 'No colour selected for deletion.');
            return;
        }
        var id = _colourDeleteId;
        try {
            hideColourBootstrapModal('confirmDeleteColourModal');
        } catch (e) {}

        $.ajax({
            url: COLOUR_BASE_URL + 'colour/delete/' + encodeURIComponent(id),
            type: 'POST',
            dataType: 'json',
            cache: false
        }).done(function(res) {
            if (res && res.status === 'success') {
                _colourDeleteId = null;
                showColourMessage('success', 'Deleted',
                    res.message || 'Colour deleted successfully.',
                    COLOUR_BASE_URL + 'colour');
            } else {
                showColourMessage('error', 'Delete Failed',
                    (res && res.message) ? res.message : 'Failed to delete colour.');
            }
        }).fail(function(xhr) {
            console.error('Delete colour AJAX failed:', xhr.status, xhr.responseText);
            showColourMessage('error', 'Error', 'Server error ' + xhr.status + ' while deleting colour.');
        });
    }

    /* ---------- ADD (single + multiple) ---------- */
    function submitAddColour(e) {
        if (e) e.preventDefault();

        var rows = document.querySelectorAll('#colourRows .colour-row-item');
        var hasRow = false;
        for (var i = 0; i < rows.length; i++) {
            var n = rows[i].querySelector('.colour-name-input').value.trim().toUpperCase();
            var a = rows[i].querySelector('.colour-avail-input').value;
            if (n !== '' || a !== '') {
                hasRow = true;
                if (n === '') {
                    showColourMessage('error', 'Error', 'Row ' + (i + 1) + ': Colour Name is required.');
                    return false;
                }
                if (a === '') {
                    showColourMessage('error', 'Error', 'Row ' + (i + 1) + ': Colour Availability is required.');
                    return false;
                }
            }
        }
        if (!hasRow) {
            showColourMessage('error', 'Error', 'Please provide at least one colour to insert.');
            return false;
        }

        $.ajax({
            url: COLOUR_BASE_URL + 'colour/add',
            type: 'POST',
            data: $('#addColourForm').serialize(),
            dataType: 'json',
            cache: false
        }).done(function(res) {
            if (res && res.status === 'success') {
                hideColourBootstrapModal('addColourModal');
                showColourMessage('success', 'Success', res.message, COLOUR_BASE_URL + 'colour');
            } else {
                showColourMessage('error', 'Error', (res && res.message) ? res.message : 'Failed to add colour');
            }
        }).fail(function(xhr) {
            console.error('Add colour AJAX failed:', xhr.status, xhr.responseText);
            showColourMessage('error', 'Error', 'Server error ' + xhr.status + ' while adding colour.');
        });
        return false;
    }

    /* ---------- EDIT SUBMIT ---------- */
    function submitEditColour(e) {
        if (e) e.preventDefault();
        var id = $('#edit_colour_id').val();
        if (!id) {
            showColourMessage('error', 'Error', 'Missing colour ID');
            return false;
        }
        // Ensure uppercase before submit (server also enforces).
        $('#edit_colour_name').val(($('#edit_colour_name').val() || '').toUpperCase());
        $.ajax({
            url: COLOUR_BASE_URL + 'colour/edit/' + encodeURIComponent(id),
            type: 'POST',
            data: $('#editColourForm').serialize(),
            dataType: 'json',
            cache: false
        }).done(function(res) {
            if (res && res.status === 'success') {
                hideColourBootstrapModal('editColourModal');
                showColourMessage('success', 'Success', res.message, COLOUR_BASE_URL + 'colour');
            } else {
                showColourMessage('error', 'Error', (res && res.message) ? res.message : 'Failed to update colour');
            }
        }).fail(function(xhr) {
            console.error('Edit colour AJAX failed:', xhr.status, xhr.responseText);
            showColourMessage('error', 'Error', 'Server error ' + xhr.status + ' while updating colour.');
        });
        return false;
    }

    /* ---------- SEARCH + FILTER ---------- */
    function applyColourFilters() {
        var search = (($('#searchColour').val() || '').toString()).toLowerCase().trim();
        var availability = ($('#filterAvailability').val() || '').toString().trim();

        var visibleCount = 0;

        $('#colourTableBody tr.colour-row').each(function() {
            var $row = $(this);
            var rowSearch = ($row.attr('data-search') || '').toLowerCase();
            var rowAvailability = ($row.attr('data-availability') || '').toString();

            var matchSearch = !search || rowSearch.indexOf(search) > -1;
            var matchAvailability = !availability || rowAvailability === availability;

            var show = matchSearch && matchAvailability;
            $row.toggle(show);
            if (show) {
                visibleCount++;
            }
        });

        $('#colourTableCount').text(visibleCount + ' record' + (visibleCount !== 1 ? 's' : ''));

        var $emptyRow = $('#colourTableBody tr.empty-row');
        var $noResultRow = $('#colourTableBody tr.no-result-row');

        if (visibleCount === 0) {
            if ($emptyRow.length) {
                $emptyRow.hide();
            }
            if (!$noResultRow.length) {
                $('#colourTableBody').append(
                    '<tr class="no-result-row"><td colspan="4" class="text-center py-4">' +
                    '<i class="bi bi-funnel text-muted me-2"></i>' +
                    '<span class="text-muted">No colours match your search or filters.</span>' +
                    '</td></tr>'
                );
            }
        } else {
            if ($noResultRow.length) {
                $noResultRow.remove();
            }
            if ($emptyRow.length) {
                $emptyRow.show();
            }
        }
    }

    function resetColourFilters() {
        $('#searchColour').val('');
        $('#filterAvailability').val('');
        applyColourFilters();
    }

    function initColourFilters() {
        applyColourFilters();
        $('#searchColour').off('keyup input').on('keyup input', applyColourFilters);
        $('#filterAvailability').off('change').on('change', applyColourFilters);
        $('#btnResetFilters').off('click').on('click', resetColourFilters);
    }

    (function initAddRowsOnOpen() {
        document.addEventListener('DOMContentLoaded', function() {
            var addModal = document.getElementById('addColourModal');
            if (!addModal) return;
            addModal.addEventListener('shown.bs.modal', function() {
                var container = document.getElementById('colourRows');
                if (container.querySelectorAll('.colour-row-item').length === 0) {
                    addColourRow();
                }
            });
        });
    })();

    (function waitForJQuery() {
        if (typeof window.jQuery === 'undefined') {
            setTimeout(waitForJQuery, 30);
            return;
        }
        jQuery(function() {
            initColourFilters();
        });
    })();
</script>

<style>
    /* Reuse the exact same styles as the Customer / Category views. */
    .customer-header {
        background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
        border-radius: 12px;
        padding: 1rem 1.5rem;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        border: 1px solid #e9ecef;
    }

    .customer-header h2 {
        font-size: 1.3rem;
        letter-spacing: -0.3px;
    }

    .customer-header p {
        font-size: 0.85rem;
        margin-bottom: 0;
    }

    .avatar-circle {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: linear-gradient(135deg, #0d6efd, #6610f2);
        color: #fff;
        font-weight: 700;
        font-size: 0.85rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .badge-availability {
        font-size: 0.85rem;
        padding: 0.5em 0.75em;
    }

    .btn-action:hover {
        background: rgba(0, 0, 0, 0.05);
        color: #495057;
        transform: scale(1.1);
    }

    .btn-action:hover.btn-outline-primary {
        color: #0d6efd;
        background: rgba(13, 110, 253, 0.1);
    }

    .btn-action:hover.btn-outline-warning {
        color: #ffc107;
        background: rgba(255, 193, 7, 0.1);
    }

    .btn-action:hover.btn-outline-danger {
        color: #dc3545;
        background: rgba(220, 53, 69, 0.1);
    }

    .btn-action.btn-outline-primary .bi {
        color: #0d6efd;
    }

    .btn-action.btn-outline-warning .bi {
        color: #d97706;
    }

    .btn-action.btn-outline-danger .bi {
        color: #dc3545;
    }

    .empty-state {
        text-align: center;
    }

    .detail-card {
        transition: background 0.2s ease;
    }

    .detail-card:hover {
        background: #f8f9fa !important;
    }

    .modal-content.border-0 {
        border-radius: 16px;
    }

    .modal-header.bg-gradient-to-r {
        border-radius: 16px 16px 0 0;
    }

    .modal-footer.bg-light {
        border-radius: 0 0 16px 16px;
    }

    .form-control-lg,
    .form-select-lg {
        padding: 0.75rem 1rem;
        font-size: 0.95rem;
    }

    .form-label {
        font-size: 0.875rem;
        margin-bottom: 0.5rem;
    }

    .modal-lg {
        max-width: 700px;
    }

    .modal-sm {
        max-width: 400px;
    }

    @media (max-width: 768px) {
        .customer-header {
            flex-direction: column;
            gap: 0.75rem;
            text-align: center;
        }

        .customer-header h2 {
            font-size: 1.15rem;
        }

        .customer-header .btn {
            width: 100%;
            justify-content: center;
        }

        .modal-lg {
            max-width: 90%;
            margin: 1rem auto;
        }

        .btn-action {
            width: 32px;
            height: 32px;
            font-size: 0.85rem;
        }
    }

    .bg-gradient-to-r {
        background: linear-gradient(to right, var(--gradient-start), var(--gradient-end));
    }

    .from-primary {
        background: linear-gradient(180deg, #3a5b90 0%, #0f172a 80%);
    }

    .from-warning {
       background: linear-gradient(180deg, #3a5b90 0%, #0f172a 80%);
    }

    .from-success {
        --gradient-start: #198754;
        --gradient-end: #20c997;
    }

    .from-indigo {
        --gradient-end: #6610f2;
    }

    .from-orange {
        --gradient-end: #fd7e14;
    }

    .from-green {
        --gradient-end: #20c997;
    }
</style>