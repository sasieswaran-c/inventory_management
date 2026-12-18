<!-- ============ PAGE HEADER ============ -->
<div class="customer-header mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center">
        <div>
            <h2 class="fw-bold text-dark mb-1"><i class="bi bi-rulers me-2 text-primary"></i>Unit Management
            </h2>
            <p class="text-muted mb-0">Manage units (e.g. KG, LITER) with availability type.</p>
        </div>
        <button type="button" class="btn btn-sm" data-bs-toggle="modal" style="background: linear-gradient(180deg, #08275a 0%); color: white;" data-bs-target="#addUnitModal">
            <i class="bi bi-plus-lg me-2"></i>Add Unit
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
                    <input type="text" id="searchUnit" class="form-control form-control-sm border-0 bg-transparent ps-0"
                        placeholder="Search by unit name or availability...">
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
        <span class="text-dark fw-semibold"><i class="bi bi-table me-2 text-muted"></i>Unit Records</span>
        <span class="badge bg-primary text-white" id="unitTableCount">0</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="unitTable">
                <thead class="table-light">
                    <tr>
                        <th class="fw-semibold text-dark">Unit</th>
                        <th class="fw-semibold text-dark">Availability</th>
                        <th class="fw-semibold text-dark" style="display: none;">Created</th>
                        <th class="fw-semibold text-dark text-end">Actions</th>
                    </tr>
                </thead>
                <tbody id="unitTableBody">
                    <?php if (!empty($units)): ?>
                        <?php foreach ($units as $u): ?>
                            <?php
                            $attr_search = strtolower(trim(
                                $u->unit_name . ' ' .
                                    $u->unit_availabltity
                            ));
                            $is_available = ($u->unit_availabltity == 'Available');
                            ?>
                            <tr class="unit-row"
                                data-availability="<?php echo htmlspecialchars($u->unit_availabltity); ?>"
                                data-search="<?php echo htmlspecialchars($attr_search); ?>">
                                <td>
                                    <div class="d-flex align-items-center">
                                        <span class="avatar-circle me-2">
                                            <?php echo strtoupper(substr($u->unit_name, 0, 1)); ?>
                                        </span>
                                        <span class="fw-medium text-dark">
                                            <?php echo htmlspecialchars($u->unit_name); ?>
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <span
                                        class="badge bg-<?php echo $is_available ? 'success' : 'secondary'; ?> badge-availability">
                                        <i
                                            class="bi bi-<?php echo $is_available ? 'check-circle-fill' : 'x-circle-fill'; ?> me-1"></i>
                                        <?php echo htmlspecialchars($u->unit_availabltity); ?>
                                    </span>
                                </td>
                                <td style="display: none;">
                                    <span class="text-muted small"><?php echo htmlspecialchars($u->unit_created); ?></span>
                                </td>
                                <td class="text-end">
                                    <button type="button" style="display: none;" class="btn btn-outline-primary btn-sm btn-action me-1"
                                        onclick="openViewUnitModal(<?php echo (int) $u->unit_id; ?>)" title="View Details">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <button type="button" class="btn btn-outline-warning btn-sm btn-action me-1"
                                        onclick="openEditUnitModal(<?php echo (int) $u->unit_id; ?>)" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <button type="button" class="btn btn-outline-danger btn-sm btn-action"
                                        onclick="openDeleteUnitModal(<?php echo (int) $u->unit_id; ?>)" title="Delete">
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
                                    <h5 class="text-muted fw-medium">No units found</h5>
                                    <p class="text-muted small">Get started by adding your first unit.</p>
                                    <button type="button" class="btn btn-primary mt-3" data-bs-toggle="modal"
                                        data-bs-target="#addUnitModal">
                                        <i class="bi bi-plus-lg me-2"></i>Add Unit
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

<!-- ============ ADD UNIT MODAL (MULTIPLE INSERT) ============ -->
<div class="modal fade" id="addUnitModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-gradient-to-r from-primary to-indigo text-white border-0 pb-3">
                <h5 class="modal-title fw-bold"><i class="bi bi-rulers me-2"></i>Add Unit</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form id="addUnitForm" method="post" action="<?php echo base_url('unit/add'); ?>" autocomplete="off"
                onsubmit="return submitAddUnit(event)">
                <div class="modal-body p-4">
                    <div id="unitRows">
                        <!-- dynamic rows injected by JS -->
                    </div>
                    <div class="mt-2">
                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="addUnitRow()">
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

<!-- ============ EDIT UNIT MODAL ============ -->
<div class="modal fade" id="editUnitModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-gradient-to-r from-warning to-orange text-white border-0 pb-3">
                <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Edit Unit</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form id="editUnitForm" method="post" action="#" autocomplete="off"
                onsubmit="return submitEditUnit(event)">
                <div class="modal-body p-4">
                    <input type="hidden" name="unit_id" id="edit_unit_id">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Unit Name <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-lg" name="unit_name"
                                id="edit_unit_name" maxlength="50" required
                                oninput="this.value = this.value.toUpperCase();">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Unit Availability <span
                                    class="text-danger">*</span></label>
                            <select class="form-select form-control-lg" name="unit_availability"
                                id="edit_unit_availability" required>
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

<!-- ============ VIEW UNIT MODAL ============ -->
<div class="modal fade" id="viewUnitModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-gradient-to-r from-success to-green text-white border-0 pb-3">
                <h5 class="modal-title fw-bold"><i class="bi bi-info-circle me-2"></i>Unit Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="detail-card p-3 bg-light rounded-3 border-0">
                            <label class="form-label fw-semibold text-muted small text-uppercase">Unit Name</label>
                            <p class="fw-bold text-dark mb-0" id="view_unit_name"></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="detail-card p-3 bg-light rounded-3 border-0">
                            <label class="form-label fw-semibold text-muted small text-uppercase">Unit
                                Availability</label>
                            <p class="fw-bold text-dark mb-0" id="view_unit_availability"></p>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="detail-card p-3 bg-light rounded-3 border-0">
                            <label class="form-label fw-semibold text-muted small text-uppercase">Created</label>
                            <p class="fw-bold text-dark mb-0" id="view_unit_created"></p>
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

<!-- ============ CONFIRM DELETE UNIT MODAL ============ -->
<div class="modal fade" id="confirmDeleteUnitModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-body text-center p-4">
                <div class="bg-danger bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                    style="width: 80px; height: 80px;">
                    <i class="bi bi-exclamation-triangle-fill text-danger fs-1"></i>
                </div>
                <h5 class="fw-bold text-dark mb-2">Confirm Delete</h5>
                <p class="text-muted mb-4">Are you sure you want to delete this unit? This action cannot be undone.
                </p>
                <div class="d-flex gap-2 justify-content-center">
                    <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger px-4" id="btnConfirmDeleteUnit"
                        onclick="confirmDeleteUnitNow()">Delete</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ============ MESSAGE MODAL ============ -->
<div class="modal fade" id="unitMessageModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header pb-3" id="unitMessageModalHeader">
                <h5 class="modal-title fw-bold" id="unitMessageModalTitle">Message</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <p class="mb-0" id="unitMessageModalBody"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary px-4" id="unitMessageModalOkBtn"
                    data-bs-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>

<script>
    var UNIT_BASE_URL = '<?php echo rtrim(base_url(), "/") . "/"; ?>';

    function showUnitBootstrapModal(id) {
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
            console.error('showUnitBootstrapModal error:', err);
        }
    }

    function hideUnitBootstrapModal(id) {
        var el = document.getElementById(id);
        if (!el) return;
        if (typeof bootstrap === 'undefined' || !bootstrap.Modal) return;
        try {
            var inst = bootstrap.Modal.getInstance(el);
            if (inst) inst.hide();
        } catch (err) {
            console.error('hideUnitBootstrapModal error:', err);
        }
    }

    var _unitMessageRedirectUrl = null;

    window.showUnitMessage = function(type, title, message, redirectUrl) {
        _unitMessageRedirectUrl = redirectUrl || null;
        var header = document.getElementById('unitMessageModalHeader');
        var ttlEl = document.getElementById('unitMessageModalTitle');
        var bodyEl = document.getElementById('unitMessageModalBody');
        var okBtn = document.getElementById('unitMessageModalOkBtn');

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
        showUnitBootstrapModal('unitMessageModal');
    };

    document.addEventListener('DOMContentLoaded', function() {
        var modalEl = document.getElementById('unitMessageModal');
        if (!modalEl) return;
        modalEl.addEventListener('hidden.bs.modal', function() {
            if (_unitMessageRedirectUrl) {
                var url = _unitMessageRedirectUrl;
                _unitMessageRedirectUrl = null;
                window.location.replace(url);
            }
        });
    });

    /* ---------- MULTIPLE INSERT: dynamic rows ---------- */
    function addUnitRow(nameVal, availVal) {
        var container = document.getElementById('unitRows');
        var row = document.createElement('div');
        row.className = 'row g-2 unit-row-item mb-2';
        row.innerHTML =
            '<div class="col-md-6">' +
            '<input type="text" class="form-control form-control-lg unit-name-input" ' +
            'name="unit_name[]" maxlength="50" placeholder="e.g. KG, LITER" ' +
            'value="' + (nameVal ? escapeAttr(nameVal) : '') + '" ' +
            'oninput="this.value = this.value.toUpperCase();">' +
            '</div>' +
            '<div class="col-md-5">' +
            '<select class="form-select form-control-lg unit-avail-input" name="unit_availability[]">' +
            '<option value="">Select Type</option>' +
            '<option value="Available"' + (availVal === 'Available' ? ' selected' : '') + '>Available</option>' +
            '<option value="Not Available"' + (availVal === 'Not Available' ? ' selected' : '') + '>Not Available</option>' +
            '</select>' +
            '</div>' +
            '<div class="col-md-1 d-flex align-items-center">' +
            '<button type="button" class="btn btn-outline-danger btn-sm" onclick="removeUnitRow(this)" title="Remove">' +
            '<i class="bi bi-trash3"></i>' +
            '</button>' +
            '</div>';
        container.appendChild(row);
    }

    function escapeAttr(s) {
        return String(s).replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    }

    function removeUnitRow(btn) {
        var container = document.getElementById('unitRows');
        if (container.querySelectorAll('.unit-row-item').length <= 1) {
            showUnitMessage('warning', 'Cannot Remove', 'At least one unit row is required.');
            return;
        }
        var row = btn.closest('.unit-row-item');
        if (row) row.remove();
    }

    /* ---------- VIEW ---------- */
    function openViewUnitModal(id) {
        if (!id) {
            showUnitMessage('error', 'Error', 'Invalid unit ID');
            return;
        }
        $.ajax({
            url: UNIT_BASE_URL + 'unit/view/' + id,
            type: 'GET',
            dataType: 'json',
            cache: false
        }).done(function(res) {
            if (res && res.status === 'success' && res.data) {
                var d = res.data;
                $('#view_unit_name').text(d.unit_name || '');
                $('#view_unit_availability').text(d.unit_availabltity || '');
                $('#view_unit_created').text(d.unit_created || '');
                showUnitBootstrapModal('viewUnitModal');
            } else {
                showUnitMessage('error', 'Error', (res && res.message) ? res.message : 'Unable to fetch details');
            }
        }).fail(function(xhr) {
            console.error('View unit AJAX failed:', xhr.status, xhr.responseText);
            showUnitMessage('error', 'Error', 'Server error ' + xhr.status + ' while fetching unit.');
        });
    }

    /* ---------- EDIT ---------- */
    function openEditUnitModal(id) {
        if (!id) {
            showUnitMessage('error', 'Error', 'Invalid unit ID');
            return;
        }
        $.ajax({
            url: UNIT_BASE_URL + 'unit/view/' + id,
            type: 'GET',
            dataType: 'json',
            cache: false
        }).done(function(res) {
            if (res && res.status === 'success' && res.data) {
                var d = res.data;
                $('#edit_unit_id').val(d.unit_id);
                $('#edit_unit_name').val(d.unit_name);
                $('#edit_unit_availability').val(d.unit_availabltity);
                showUnitBootstrapModal('editUnitModal');
            } else {
                showUnitMessage('error', 'Error', (res && res.message) ? res.message : 'Unable to fetch details');
            }
        }).fail(function(xhr) {
            console.error('Edit-load unit AJAX failed:', xhr.status, xhr.responseText);
            showUnitMessage('error', 'Error', 'Server error ' + xhr.status + ' while loading unit.');
        });
    }

    /* ---------- DELETE ---------- */
    var _unitDeleteId = null;

    function openDeleteUnitModal(id) {
        if (!id) {
            showUnitMessage('error', 'Error', 'Invalid unit ID');
            return;
        }
        _unitDeleteId = id;
        showUnitBootstrapModal('confirmDeleteUnitModal');
    }

    function confirmDeleteUnitNow() {
        if (!_unitDeleteId) {
            showUnitMessage('error', 'Error', 'No unit selected for deletion.');
            return;
        }
        var id = _unitDeleteId;
        try {
            hideUnitBootstrapModal('confirmDeleteUnitModal');
        } catch (e) {}

        $.ajax({
            url: UNIT_BASE_URL + 'unit/delete/' + encodeURIComponent(id),
            type: 'POST',
            dataType: 'json',
            cache: false
        }).done(function(res) {
            if (res && res.status === 'success') {
                _unitDeleteId = null;
                showUnitMessage('success', 'Deleted',
                    res.message || 'Unit deleted successfully.',
                    UNIT_BASE_URL + 'unit');
            } else {
                showUnitMessage('error', 'Delete Failed',
                    (res && res.message) ? res.message : 'Failed to delete unit.');
            }
        }).fail(function(xhr) {
            console.error('Delete unit AJAX failed:', xhr.status, xhr.responseText);
            showUnitMessage('error', 'Error', 'Server error ' + xhr.status + ' while deleting unit.');
        });
    }

    /* ---------- ADD (single + multiple) ---------- */
    function submitAddUnit(e) {
        if (e) e.preventDefault();

        var rows = document.querySelectorAll('#unitRows .unit-row-item');
        var hasRow = false;
        for (var i = 0; i < rows.length; i++) {
            var n = rows[i].querySelector('.unit-name-input').value.trim().toUpperCase();
            var a = rows[i].querySelector('.unit-avail-input').value;
            if (n !== '' || a !== '') {
                hasRow = true;
                if (n === '') {
                    showUnitMessage('error', 'Error', 'Row ' + (i + 1) + ': Unit Name is required.');
                    return false;
                }
                if (a === '') {
                    showUnitMessage('error', 'Error', 'Row ' + (i + 1) + ': Unit Availability is required.');
                    return false;
                }
            }
        }
        if (!hasRow) {
            showUnitMessage('error', 'Error', 'Please provide at least one unit to insert.');
            return false;
        }

        $.ajax({
            url: UNIT_BASE_URL + 'unit/add',
            type: 'POST',
            data: $('#addUnitForm').serialize(),
            dataType: 'json',
            cache: false
        }).done(function(res) {
            if (res && res.status === 'success') {
                hideUnitBootstrapModal('addUnitModal');
                showUnitMessage('success', 'Success', res.message, UNIT_BASE_URL + 'unit');
            } else {
                showUnitMessage('error', 'Error', (res && res.message) ? res.message : 'Failed to add unit');
            }
        }).fail(function(xhr) {
            console.error('Add unit AJAX failed:', xhr.status, xhr.responseText);
            showUnitMessage('error', 'Error', 'Server error ' + xhr.status + ' while adding unit.');
        });
        return false;
    }

    /* ---------- EDIT SUBMIT ---------- */
    function submitEditUnit(e) {
        if (e) e.preventDefault();
        var id = $('#edit_unit_id').val();
        if (!id) {
            showUnitMessage('error', 'Error', 'Missing unit ID');
            return false;
        }
        // Ensure uppercase before submit (server also enforces).
        $('#edit_unit_name').val(($('#edit_unit_name').val() || '').toUpperCase());
        $.ajax({
            url: UNIT_BASE_URL + 'unit/edit/' + encodeURIComponent(id),
            type: 'POST',
            data: $('#editUnitForm').serialize(),
            dataType: 'json',
            cache: false
        }).done(function(res) {
            if (res && res.status === 'success') {
                hideUnitBootstrapModal('editUnitModal');
                showUnitMessage('success', 'Success', res.message, UNIT_BASE_URL + 'unit');
            } else {
                showUnitMessage('error', 'Error', (res && res.message) ? res.message : 'Failed to update unit');
            }
        }).fail(function(xhr) {
            console.error('Edit unit AJAX failed:', xhr.status, xhr.responseText);
            showUnitMessage('error', 'Error', 'Server error ' + xhr.status + ' while updating unit.');
        });
        return false;
    }

    /* ---------- SEARCH + FILTER ---------- */
    function applyUnitFilters() {
        var search = (($('#searchUnit').val() || '').toString()).toLowerCase().trim();
        var availability = ($('#filterAvailability').val() || '').toString().trim();

        var visibleCount = 0;

        $('#unitTableBody tr.unit-row').each(function() {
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

        $('#unitTableCount').text(visibleCount + ' record' + (visibleCount !== 1 ? 's' : ''));

        var $emptyRow = $('#unitTableBody tr.empty-row');
        var $noResultRow = $('#unitTableBody tr.no-result-row');

        if (visibleCount === 0) {
            if ($emptyRow.length) {
                $emptyRow.hide();
            }
            if (!$noResultRow.length) {
                $('#unitTableBody').append(
                    '<tr class="no-result-row"><td colspan="4" class="text-center py-4">' +
                    '<i class="bi bi-funnel text-muted me-2"></i>' +
                    '<span class="text-muted">No units match your search or filters.</span>' +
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

    function resetUnitFilters() {
        $('#searchUnit').val('');
        $('#filterAvailability').val('');
        applyUnitFilters();
    }

    function initUnitFilters() {
        applyUnitFilters();
        $('#searchUnit').off('keyup input').on('keyup input', applyUnitFilters);
        $('#filterAvailability').off('change').on('change', applyUnitFilters);
        $('#btnResetFilters').off('click').on('click', resetUnitFilters);
    }

    (function initAddRowsOnOpen() {
        document.addEventListener('DOMContentLoaded', function() {
            var addModal = document.getElementById('addUnitModal');
            if (!addModal) return;
            addModal.addEventListener('shown.bs.modal', function() {
                var container = document.getElementById('unitRows');
                if (container.querySelectorAll('.unit-row-item').length === 0) {
                    addUnitRow();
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
            initUnitFilters();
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