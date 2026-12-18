<!-- ============ PAGE HEADER ============ -->
<div class="site-code-header mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center">
        <div>
            <h2 class="fw-bold text-dark mb-1"><i class="bi bi-barcode me-2 text-primary"></i>Site Code Management</h2>
            <p class="text-muted mb-0">Manage and organize site codes with roles and availability status.</p>
        </div>
        <button type="button" class="btn btn-sm" data-bs-toggle="modal" style="background: linear-gradient(180deg, #08275a 0%); color: white;" data-bs-target="#addSiteCodeModal">
            <i class="bi bi-plus-lg me-2"></i>Add Site Code
        </button>
    </div>
</div>


<!-- ============ SEARCH & FILTER ============ -->
<div class="card bg-white shadow-sm border-0 mb-4">
    <div class="card-body p-3">
        <div class="row g-2 align-items-center">
            <!-- Search box -->
            <div class="col-lg-6 col-md-12">
                <div class="d-flex align-items-center bg-light rounded px-3 py-2">
                    <i class="bi bi-search text-muted me-2"></i>
                    <input type="text" id="searchSiteCode"
                        class="form-control form-control-sm border-0 bg-transparent ps-0"
                        placeholder="Search site codes...">
                </div>
            </div>

            <!-- Availability filter -->
            <div class="col-lg-3 col-md-6">
                <select id="filterStatus" class="form-select form-select-sm">
                    <option value="">All Availability</option>
                    <option value="Available">Available</option>
                    <option value="Not_Available">Not Available</option>
                </select>
            </div>

            <!-- Role filter -->
            <div class="col-lg-2 col-md-4">
                <select id="filterRoll" class="form-select form-select-sm">
                    <option value="">All Roles</option>
                    <option value="Admin">Admin</option>
                    <option value="Superadmin">Superadmin</option>
                </select>
            </div>

            <!-- Reset button -->
            <div class="col-lg-1 col-md-2 text-lg-end text-center">
                <button type="button" id="btnResetSiteCodeFilters" class="btn btn-outline-secondary btn-sm w-100">
                    <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ============ DATA TABLE ============ -->
<div class="card bg-white shadow-sm border-0">
    <div class="card-header bg-transparent border-0 py-3 px-4 d-flex justify-content-between align-items-center">
        <span class="text-dark fw-semibold"><i class="bi bi-table me-2 text-muted"></i>Site Code Records</span>
        <span class="badge bg-primary text-white" id="tableCount">0</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="siteCodeTable">
                <thead class="table-light">
                    <tr>
                        <th class="fw-semibold text-dark">Site Code</th>
                        <th class="fw-semibold text-dark">Role</th>
                        <th class="fw-semibold text-dark">Availability</th>
                        <th class="fw-semibold text-dark text-end">Actions</th>
                    </tr>
                </thead>
                <tbody id="siteCodeTableBody">
                    <?php if (!empty($site_codes)): ?>
                        <?php foreach ($site_codes as $sc): ?>
                            <?php
                            $attr_search = strtolower(trim(
                                ($sc->site_code ?? '') . ' ' .
                                ($sc->site_code_roll ?? '') . ' ' .
                                ($sc->site_code_available ?? '')
                            ));
                            ?>
                            <tr class="site-code-row" data-site-code="<?php echo htmlspecialchars($sc->site_code ?? ''); ?>"
                                data-role="<?php echo htmlspecialchars($sc->site_code_roll ?? ''); ?>"
                                data-availability="<?php echo htmlspecialchars($sc->site_code_available ?? ''); ?>"
                                data-search="<?php echo htmlspecialchars($attr_search); ?>">
                                <td>
                                    <div class="d-flex align-items-center">
                                        <span class="badge bg-light text-dark border me-2 fw-medium">
                                            <?php echo htmlspecialchars($sc->site_code); ?>
                                        </span>
                                        <small class="text-muted fw-medium">
                                            <?php echo htmlspecialchars($sc->sitecode_created); ?>
                                        </small>
                                    </div>
                                </td>
                                <td>
                                    <span
                                        class="badge bg-<?php echo $sc->site_code_roll == 'Superadmin' ? 'danger' : 'primary'; ?> badge-role">
                                        <i
                                            class="bi bi-<?php echo $sc->site_code_roll == 'Superadmin' ? 'person-star' : 'person'; ?> me-1"></i>
                                        <?php echo htmlspecialchars($sc->site_code_roll); ?>
                                    </span>
                                </td>
                                <td>
                                    <span
                                        class="badge bg-<?php echo $sc->site_code_available == 'Available' ? 'success' : 'warning'; ?> badge-availability">
                                        <?php echo htmlspecialchars($sc->site_code_available); ?>
                                    </span>
                                </td>
                                <td class="text-end">
                                    <button type="button" class="btn btn-outline-primary btn-sm btn-action me-1"
                                        onclick="openViewModal(<?php echo (int) $sc->site_code_id; ?>)" title="View Details">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <button type="button" class="btn btn-outline-warning btn-sm btn-action me-1"
                                        onclick="openEditModal(<?php echo (int) $sc->site_code_id; ?>)" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <button type="button" class="btn btn-outline-danger btn-sm btn-action"
                                        onclick="openDeleteModal(<?php echo (int) $sc->site_code_id; ?>)" title="Delete">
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
                                    <h5 class="text-muted fw-medium">No site codes found</h5>
                                    <p class="text-muted small">Get started by adding your first site code.</p>
                                    <button type="button" class="btn btn-primary mt-3" data-bs-toggle="modal"
                                        data-bs-target="#addSiteCodeModal">
                                        <i class="bi bi-plus-lg me-2"></i>Add Site Code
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
<!-- ============ ADD SITE CODE MODAL ============ -->
<div class="modal fade" id="addSiteCodeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-gradient-to-r from-primary to-indigo text-white border-0 pb-3">
                <h5 class="modal-title fw-bold"><i class="bi bi-plus-circle me-2"></i>Add Site Code</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form id="addSiteCodeForm" method="post" action="<?php echo base_url('site_code/add'); ?>"
                autocomplete="off" onsubmit="return submitAddSiteCode(event)">
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Site Code <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-lg" name="site_code" id="add_site_code"
                                maxlength="25" placeholder="e.g. SC001" required>
                            <div class="form-text text-muted">Enter a unique site code (max 25 characters)</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Site Code Role <span
                                    class="text-danger">*</span></label>
                            <select class="form-select form-control-lg" name="site_code_roll" id="add_site_code_roll"
                                required>
                                <option value="">Select Role</option>
                                <option value="Admin">Admin</option>
                                <option value="Superadmin" id="add_superadmin_option">Superadmin</option>
                            </select>
                            <div class="form-text text-danger small" id="superadminNote" style="display:none;">
                                <i class="bi bi-exclamation-circle me-1"></i> Only one Superadmin is allowed.
                            </div>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-semibold text-dark">Availability Status</label>
                            <select class="form-select form-control-lg" name="site_code_available"
                                id="add_site_code_available">
                                <option value="Available">Available</option>
                                <option value="Not_Available">Not Available</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 bg-light">
                    <button type="button" class="btn btn-outline-secondary btn-lg px-4" data-bs-dismiss="modal">
                        Cancel
                    </button>
                    <button type="submit" class="btn btn-primary btn-lg px-3">
                        <i class="bi bi-save me-2"></i>Save
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- ============ EDIT SITE CODE MODAL ============ -->
<div class="modal fade" id="editSiteCodeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-gradient-to-r from-warning to-orange text-white border-0 pb-3">
                <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Edit Site Code</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form id="editSiteCodeForm" method="post" action="#" autocomplete="off"
                onsubmit="return submitEditSiteCode(event)">
                <div class="modal-body p-4">
                    <input type="hidden" name="site_code_id" id="edit_site_code_id">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Site Code <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-lg" name="site_code" id="edit_site_code"
                                maxlength="25" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Site Code Role <span
                                    class="text-danger">*</span></label>
                            <select class="form-select form-control-lg" name="site_code_roll" id="edit_site_code_roll"
                                required>
                                <option value="">Select Role</option>
                                <option value="Admin">Admin</option>
                                <option value="Superadmin" id="edit_superadmin_option">Superadmin</option>
                            </select>
                            <div class="form-text text-danger small" id="editSuperadminNote" style="display:none;">
                                <i class="bi bi-exclamation-circle me-1"></i> Only one Superadmin is allowed.
                            </div>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-semibold text-dark">Availability Status</label>
                            <select class="form-select form-control-lg" name="site_code_available"
                                id="edit_site_code_available">
                                <option value="Available">Available</option>
                                <option value="Not_Available">Not Available</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 bg-light">
                    <button type="button" class="btn btn-outline-secondary btn-lg px-4" data-bs-dismiss="modal">
                        Cancel
                    </button>
                    <button type="submit" class="btn btn-warning btn-lg px-3">
                        <i class="bi bi-check-lg me-2"></i>Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- ============ VIEW SITE CODE MODAL ============ -->
<div class="modal fade" id="viewSiteCodeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-gradient-to-r from-success to-green text-white border-0 pb-3">
                <h5 class="modal-title fw-bold"><i class="bi bi-info-circle me-2"></i>Site Code Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="detail-card p-3 bg-light rounded-3 border-0">
                            <label class="form-label fw-semibold text-muted small text-uppercase">Site Code</label>
                            <p class="fw-bold text-dark mb-0" id="view_site_code"></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="detail-card p-3 bg-light rounded-3 border-0">
                            <label class="form-label fw-semibold text-muted small text-uppercase">Role</label>
                            <p class="fw-bold text-dark mb-0" id="view_site_code_roll"></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="detail-card p-3 bg-light rounded-3 border-0">
                            <label class="form-label fw-semibold text-muted small text-uppercase">Availability</label>
                            <p class="fw-bold text-dark mb-0" id="view_site_code_available"></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="detail-card p-3 bg-light rounded-3 border-0">
                            <label class="form-label fw-semibold text-muted small text-uppercase">Created Date</label>
                            <p class="fw-bold text-dark mb-0" id="view_sitecode_created"></p>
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
<!-- ============ CONFIRM DELETE MODAL ============ -->
<div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-body text-center p-4">
                <div class="bg-danger bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                    style="width: 80px; height: 80px;">
                    <i class="bi bi-exclamation-triangle-fill text-danger fs-1"></i>
                </div>
                <h5 class="fw-bold text-dark mb-2">Confirm Delete</h5>
                <p class="text-muted mb-4">Are you sure you want to delete this site code? This action cannot be undone.
                </p>
                <div class="d-flex gap-2 justify-content-center">
                    <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger px-4" id="btnConfirmDelete"
                        onclick="confirmDeleteNow()">Delete</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ============ MESSAGE MODAL ============ -->
<div class="modal fade" id="messageModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header pb-3" id="messageModalHeader">
                <h5 class="modal-title fw-bold" id="messageModalTitle">Message</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <p class="mb-0" id="messageModalBody"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary px-4" id="messageModalOkBtn"
                    data-bs-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>
<script>
    /* =========================================================
       BASE_URL — guaranteed trailing slash
       ========================================================= */
    var BASE_URL = '<?php echo rtrim(base_url(), "/") . "/"; ?>';

    /* =========================================================
       Bootstrap modal helpers
       ========================================================= */
    function showBootstrapModal(id) {
        var el = document.getElementById(id);
        if (!el) { console.error('Modal not found:', id); return; }
        if (typeof bootstrap === 'undefined' || !bootstrap.Modal) {
            console.error('Bootstrap JS not loaded — cannot show modal:', id);
            return;
        }
        try {
            bootstrap.Modal.getOrCreateInstance(el).show();
        } catch (err) {
            console.error('showBootstrapModal error:', err);
        }
    }

    function hideBootstrapModal(id) {
        var el = document.getElementById(id);
        if (!el) return;
        if (typeof bootstrap === 'undefined' || !bootstrap.Modal) return;
        try {
            var inst = bootstrap.Modal.getInstance(el);
            if (inst) inst.hide();
        } catch (err) {
            console.error('hideBootstrapModal error:', err);
        }
    }

    /* =========================================================
       Message Modal helper (replaces alert())
       ========================================================= */
    var _messageRedirectUrl = null;

    window.showMessage = function (type, title, message, redirectUrl) {
        _messageRedirectUrl = redirectUrl || null;
        var header = document.getElementById('messageModalHeader');
        var ttlEl = document.getElementById('messageModalTitle');
        var bodyEl = document.getElementById('messageModalBody');
        var okBtn = document.getElementById('messageModalOkBtn');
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
        showBootstrapModal('messageModal');
    };

    window.showMessageModal = window.showMessage;

    document.addEventListener('DOMContentLoaded', function () {
        var okBtn = document.getElementById('messageModalOkBtn');
        var modalEl = document.getElementById('messageModal');
        if (!okBtn || !modalEl) return;
        modalEl.addEventListener('hidden.bs.modal', function () {
            if (_messageRedirectUrl) {
                var url = _messageRedirectUrl;
                _messageRedirectUrl = null;
                window.location.replace(url);
            }
        });
    });
    /* =========================================================
       Open View Modal
       ========================================================= */
    function openViewModal(id) {
        if (!id) { showMessage('error', 'Error', 'Invalid site code ID'); return; }
        $.ajax({
            url: BASE_URL + 'site_code/view/' + id,
            type: 'GET',
            dataType: 'json',
            cache: false
        }).done(function (res) {
            if (res && res.status === 'success' && res.data) {
                var d = res.data;
                $('#view_site_code').text(d.site_code || '');
                $('#view_site_code_roll').text(d.site_code_roll || '');
                $('#view_site_code_available').text(d.site_code_available || '');
                $('#view_sitecode_created').text(d.sitecode_created || '');
                showBootstrapModal('viewSiteCodeModal');
            } else {
                showMessage('error', 'Error', (res && res.message) ? res.message : 'Unable to fetch details');
            }
        }).fail(function (xhr) {
            console.error('View AJAX failed:', xhr.status, xhr.responseText);
            showMessage('error', 'Error',
                'Server error ' + xhr.status + ' while fetching site code.');
        });
    }

    /* =========================================================
       Open Edit Modal
       ========================================================= */
    function openEditModal(id) {
        if (!id) { showMessage('error', 'Error', 'Invalid site code ID'); return; }
        $.ajax({
            url: BASE_URL + 'site_code/view/' + id,
            type: 'GET',
            dataType: 'json',
            cache: false
        }).done(function (res) {
            if (res && res.status === 'success' && res.data) {
                var d = res.data;
                $('#edit_site_code_id').val(d.site_code_id);
                $('#edit_site_code').val(d.site_code);
                $('#edit_site_code_roll').val(d.site_code_roll);
                $('#edit_site_code_available').val(d.site_code_available);
                showBootstrapModal('editSiteCodeModal');
            } else {
                showMessage('error', 'Error', (res && res.message) ? res.message : 'Unable to fetch details');
            }
        }).fail(function (xhr) {
            console.error('Edit-load AJAX failed:', xhr.status, xhr.responseText);
            showMessage('error', 'Error',
                'Server error ' + xhr.status + ' while loading site code.');
        });
    }

    /* =========================================================
       Delete — open confirm + execute
       ========================================================= */
    var _deleteId = null;

    function openDeleteModal(id) {
        if (!id) { showMessage('error', 'Error', 'Invalid site code ID'); return; }
        _deleteId = id;
        showBootstrapModal('confirmDeleteModal');
    }

    function confirmDeleteNow() {
        if (!_deleteId) {
            showMessage('error', 'Error', 'No site code selected for deletion.');
            return;
        }
        var id = _deleteId;
        try { hideBootstrapModal('confirmDeleteModal'); } catch (e) { }
        $.ajax({
            url: BASE_URL + 'site_code/delete/' + encodeURIComponent(id),
            type: 'POST',
            dataType: 'json',
            cache: false
        }).done(function (res) {
            if (res && res.status === 'success') {
                _deleteId = null;
                showMessage('success', 'Deleted', res.message || 'Site code deleted successfully.',
                    BASE_URL + 'site_code');
            } else {
                showMessage('error', 'Delete Failed',
                    (res && res.message) ? res.message : 'Failed to delete site code.');
            }
        }).fail(function (xhr) {
            console.error('Delete AJAX failed:', xhr.status, xhr.responseText);
            showMessage('error', 'Error',
                'Server error ' + xhr.status + ' while deleting.');
        });
    }
    /* =========================================================
       Form Submit Handlers
       ========================================================= */
    function submitAddSiteCode(e) {
        if (e) e.preventDefault();
        $.ajax({
            url: BASE_URL + 'site_code/add',
            type: 'POST',
            data: $('#addSiteCodeForm').serialize(),
            dataType: 'json',
            cache: false
        }).done(function (res) {
            if (res && res.status === 'success') {
                hideBootstrapModal('addSiteCodeModal');
                $('#addSiteCodeForm')[0].reset();
                showMessage('success', 'Success', res.message, BASE_URL + 'site_code');
            } else {
                showMessage('error', 'Error', (res && res.message) ? res.message : 'Failed to add');
            }
        }).fail(function (xhr) {
            console.error('Add AJAX failed:', xhr.status, xhr.responseText);
            showMessage('error', 'Error', 'Server error ' + xhr.status + ' while adding.');
        });
        return false;
    }

    function submitEditSiteCode(e) {
        if (e) e.preventDefault();
        var id = $('#edit_site_code_id').val();
        if (!id) { showMessage('error', 'Error', 'Missing site code ID'); return false; }
        $.ajax({
            url: BASE_URL + 'site_code/edit/' + encodeURIComponent(id),
            type: 'POST',
            data: $('#editSiteCodeForm').serialize(),
            dataType: 'json',
            cache: false
        }).done(function (res) {
            if (res && res.status === 'success') {
                hideBootstrapModal('editSiteCodeModal');
                showMessage('success', 'Success', res.message, BASE_URL + 'site_code');
            } else {
                showMessage('error', 'Error', (res && res.message) ? res.message : 'Failed to update');
            }
        }).fail(function (xhr) {
            console.error('Edit-save AJAX failed:', xhr.status, xhr.responseText);
            showMessage('error', 'Error', 'Server error ' + xhr.status + ' while updating.');
        });
        return false;
    }

    /* =========================================================
       UNIFIED FILTER + SEARCH
       The three previous handlers each called $(this).toggle()
       over the whole tbody, so applying a second filter wiped out
       the first one's effect and the count badge never updated.
       Now a single function evaluates search + availability + role
       together. Each row carries data-search, data-role and
       data-availability attributes.
       ========================================================= */
    function applySiteCodeFilters() {
        var search = (($('#searchSiteCode').val() || '').toString()).toLowerCase().trim();
        var availability = ($('#filterStatus').val() || '').toString().trim();
        var role = ($('#filterRoll').val() || '').toString().trim();

        var visibleCount = 0;

        $('#siteCodeTableBody tr.site-code-row').each(function () {
            var $row = $(this);

            var rowSearch = ($row.attr('data-search') || '').toLowerCase();
            var rowAvailability = ($row.attr('data-availability') || '').toString();
            var rowRole = ($row.attr('data-role') || '').toString();

            var matchSearch = !search || rowSearch.indexOf(search) > -1;
            var matchAvailability = !availability || rowAvailability === availability;
            var matchRole = !role || rowRole === role;

            var show = matchSearch && matchAvailability && matchRole;
            $row.toggle(show);
            if (show) { visibleCount++; }
        });

        // Update count badge
        $('#tableCount').text(visibleCount + ' record' + (visibleCount !== 1 ? 's' : ''));

        // Show / hide empty / no-result rows
        var $emptyRow = $('#siteCodeTableBody tr.empty-row');
        var $noResultRow = $('#siteCodeTableBody tr.no-result-row');

        if (visibleCount === 0) {
            if ($emptyRow.length) { $emptyRow.hide(); }
            if (!$noResultRow.length) {
                $('#siteCodeTableBody').append(
                    '<tr class="no-result-row"><td colspan="4" class="text-center py-4">' +
                    '<i class="bi bi-funnel text-muted me-2"></i>' +
                    '<span class="text-muted">No site codes match your search or filters.</span>' +
                    '</td></tr>'
                );
            }
        } else {
            if ($noResultRow.length) { $noResultRow.remove(); }
            if ($emptyRow.length) { $emptyRow.show(); }
        }
    }

    function resetSiteCodeFilters() {
        $('#searchSiteCode').val('');
        $('#filterStatus').val('');
        $('#filterRoll').val('');
        applySiteCodeFilters();
    }

    /* =========================================================
       Document Ready — filters, superadmin check
       ========================================================= */
    /* =========================================================
       SAFE INIT — jQuery may be loaded in layout/footer AFTER
       this inline script runs. If $ is undefined at parse time,
       the top-level $(function(){...}) throws and NEITHER the
       filter handlers NOR the superadmin-exists check run —
       classic "filters don't work for Superadmin" symptom,
       since this whole module is Superadmin-only. Add/Edit/
       Delete still work because they fire on user interaction,
       by which time jQuery has loaded.
       Wait for jQuery, then bind on DOM-ready.
       ========================================================= */
    function initSiteCodeFilters() {
        // Initial count + row visibility
        applySiteCodeFilters();

        // Live events (off + on guards against any double-binding)
        $('#searchSiteCode').off('keyup input').on('keyup input', applySiteCodeFilters);
        $('#filterStatus').off('change').on('change', applySiteCodeFilters);
        $('#filterRoll').off('change').on('change', applySiteCodeFilters);
        $('#btnResetSiteCodeFilters').off('click').on('click', resetSiteCodeFilters);
    }

    function runSuperadminExistsCheck() {
        // Superadmin-already-exists check (hides the Superadmin
        // option in both Add and Edit modals if one already exists).
        $.ajax({
            url: BASE_URL + 'site_code/check_superadmin_exists',
            type: 'GET',
            dataType: 'json',
            cache: false
        }).done(function (res) {
            if (res && res.exists) {
                $('#add_superadmin_option').hide();
                $('#edit_superadmin_option').hide();
                $('#superadminNote').show();
                $('#editSuperadminNote').show();
            } else {
                $('#add_superadmin_option').show();
                $('#edit_superadmin_option').show();
                $('#superadminNote').hide();
                $('#editSuperadminNote').hide();
            }
        }).fail(function (xhr) {
            console.warn('check_superadmin_exists failed:', xhr.status);
        });
    }

    (function waitForJQuery() {
        if (typeof window.jQuery === 'undefined') {
            setTimeout(waitForJQuery, 30);
            return;
        }
        // jQuery is available — run init on DOM-ready (fires
        // immediately if the DOM is already ready).
        jQuery(function () {
            initSiteCodeFilters();
            runSuperadminExistsCheck();
        });
    })();
</script>
<style>
    /* ===== Site Code Management Custom Styles ===== */
    .site-code-header {
        background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
        border-radius: 12px;
        padding: 1rem 1.5rem;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        border: 1px solid #e9ecef;
    }

    .site-code-header h2 {
        font-size: 1.3rem;
        letter-spacing: -0.3px;
    }

    .site-code-header p {
        font-size: 0.85rem;
        margin-bottom: 0;
    }

    .badge-role,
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

    /* ===== Action icon colors — always-on, readable contrast ===== */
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
        .site-code-header {
            flex-direction: column;
            gap: 0.75rem;
            text-align: center;
        }

        .site-code-header h2 {
            font-size: 1.15rem;
        }

        .site-code-header .btn {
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