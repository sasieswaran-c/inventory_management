<!-- ============ PAGE HEADER ============ -->
<div class="gst-header mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center">
        <div>
            <h2 class="fw-bold text-dark mb-1"><i class="bi bi-percent me-2 text-primary"></i>GST Management</h2>
            <p class="text-muted mb-0">Manage GST numbers with availability status.</p>
        </div>
        <button type="button" class="btn btn-sm" data-bs-toggle="modal" style="background: linear-gradient(180deg, #08275a 0%); color: white;" data-bs-target="#addGstModal">
            <i class="bi bi-plus-lg me-2"></i>Add GST
        </button>
    </div>
</div>

<!-- ============ SEARCH + FILTERS ============ -->
<div class="card bg-white shadow-sm border-0 mb-4">
    <div class="card-body p-3">
        <div class="row g-2 align-items-center">
            <!-- Search box -->
            <div class="col-lg-7 col-md-12">
                <div class="d-flex align-items-center bg-light rounded px-3 py-2">
                    <i class="bi bi-search text-muted me-2"></i>
                    <input type="text" id="searchGst" class="form-control form-control-sm border-0 bg-transparent ps-0"
                        placeholder="Search GST numbers...">
                </div>
            </div>

            <!-- Availability filter -->
            <div class="col-lg-4 col-md-8">
                <select id="filterAvailability" class="form-select form-select-sm">
                    <option value="">All Availability</option>
                    <option value="Available">Available</option>
                    <option value="Not_Available">Not Available</option>
                </select>
            </div>

            <!-- Reset button -->
            <div class="col-lg-1 col-md-4 text-lg-end text-center">
                <button type="button" id="btnResetGstFilters" class="btn btn-outline-secondary btn-sm w-100">
                    <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ============ DATA TABLE ============ -->
<div class="card bg-white shadow-sm border-0">
    <div class="card-header bg-transparent border-0 py-3 px-4 d-flex justify-content-between align-items-center">
        <span class="text-dark fw-semibold"><i class="bi bi-table me-2 text-muted"></i>GST Records</span>
        <span class="badge bg-primary text-white" id="gstTableCount">0</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="gstTable">
                <thead class="table-light">
                    <tr>
                        <th class="fw-semibold text-dark">GST Number</th>
                        <th class="fw-semibold text-dark">Availability</th>
                        <th class="fw-semibold text-dark" style="display: none;">Created</th>
                        <th class="fw-semibold text-dark text-end">Actions</th>
                    </tr>
                </thead>
                <tbody id="gstTableBody">
                    <?php if (!empty($gsts)): ?>
                        <?php foreach ($gsts as $g): ?>
                            <?php
                            $attr_search = strtolower(trim(
                                ($g->gst ?? '') . ' ' .
                                ($g->gst_available ?? '') . ' ' .
                                ($g->gst_created ?? '')
                            ));
                            ?>
                            <tr class="gst-row" data-search="<?php echo htmlspecialchars($attr_search); ?>"
                                data-availability="<?php echo htmlspecialchars($g->gst_available ?? ''); ?>">
                                <td>
                                    <div class="d-flex align-items-center">
                                        <span class="badge bg-light text-dark border me-2 fw-medium">
                                            <?php echo "$g->gst%"; ?>
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <span
                                        class="badge bg-<?php echo ($g->gst_available == 'Available') ? 'success' : 'warning'; ?> badge-availability">
                                        <i
                                            class="bi bi-<?php echo ($g->gst_available == 'Available') ? 'check-circle' : 'x-circle'; ?> me-1"></i>
                                        <?php echo htmlspecialchars($g->gst_available); ?>
                                    </span>
                                </td>
                                <td style="display: none;">
                                    <small class="text-muted fw-medium"><?php echo htmlspecialchars($g->gst_created); ?></small>
                                </td>
                                <td class="text-end">
                                    <button type="button" style="display: none;" class="btn btn-outline-primary btn-sm btn-action me-1"
                                        onclick="openViewGstModal(<?php echo (int) $g->gst_id; ?>)" title="View Details">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <button type="button" class="btn btn-outline-warning btn-sm btn-action me-1"
                                        onclick="openEditGstModal(<?php echo (int) $g->gst_id; ?>)" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <button type="button" class="btn btn-outline-danger btn-sm btn-action"
                                        onclick="openDeleteGstModal(<?php echo (int) $g->gst_id; ?>)" title="Delete">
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
                                    <h5 class="text-muted fw-medium">No GST records found</h5>
                                    <p class="text-muted small">Get started by adding your first GST number.</p>
                                    <button type="button" class="btn btn-primary mt-3" data-bs-toggle="modal"
                                        data-bs-target="#addGstModal">
                                        <i class="bi bi-plus-lg me-2"></i>Add GST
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

<!-- ============ ADD GST MODAL ============ -->
<div class="modal fade" id="addGstModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-gradient-to-r from-primary to-indigo text-white border-0 pb-3">
                <h5 class="modal-title fw-bold"><i class="bi bi-plus-circle me-2"></i>Add GST</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form id="addGstForm" method="post" action="<?php echo base_url('gst/add'); ?>" autocomplete="off"
                onsubmit="return submitAddGst(event)">
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">GST Number <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-lg" name="gst" id="add_gst"
                                maxlength="5" inputmode="numeric" pattern="[0-9]{1,5}" placeholder="e.g. 18" required>
                            <div class="form-text text-muted">Numbers only, max 5 digits</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Availability Status <span
                                    class="text-danger">*</span></label>
                            <select class="form-select form-control-lg" name="gst_available" id="add_gst_available"
                                required>
                                <option value="">Select Status</option>
                                <option value="Available">Available</option>
                                <option value="Not_Available">Not Available</option>
                            </select>
                        </div>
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

<!-- ============ EDIT GST MODAL ============ -->
<div class="modal fade" id="editGstModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-gradient-to-r from-warning to-orange text-white border-0 pb-3">
                <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Edit GST</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form id="editGstForm" method="post" action="#" autocomplete="off" onsubmit="return submitEditGst(event)">
                <div class="modal-body p-4">
                    <input type="hidden" name="gst_id" id="edit_gst_id">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">GST Number <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-lg" name="gst" id="edit_gst"
                                maxlength="5" inputmode="numeric" pattern="[0-9]{1,5}" required>
                            <div class="form-text text-muted">Numbers only, max 5 digits</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Availability Status <span
                                    class="text-danger">*</span></label>
                            <select class="form-select form-control-lg" name="gst_available" id="edit_gst_available"
                                required>
                                <option value="">Select Status</option>
                                <option value="Available">Available</option>
                                <option value="Not_Available">Not Available</option>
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

<!-- ============ VIEW GST MODAL ============ -->
<div class="modal fade" id="viewGstModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-gradient-to-r from-success to-green text-white border-0 pb-3">
                <h5 class="modal-title fw-bold"><i class="bi bi-info-circle me-2"></i>GST Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="detail-card p-3 bg-light rounded-3 border-0">
                            <label class="form-label fw-semibold text-muted small text-uppercase">GST Number</label>
                            <p class="fw-bold text-dark mb-0" id="view_gst"></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="detail-card p-3 bg-light rounded-3 border-0">
                            <label class="form-label fw-semibold text-muted small text-uppercase">Availability</label>
                            <p class="fw-bold text-dark mb-0" id="view_gst_available"></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="detail-card p-3 bg-light rounded-3 border-0">
                            <label class="form-label fw-semibold text-muted small text-uppercase">Created Date</label>
                            <p class="fw-bold text-dark mb-0" id="view_gst_created"></p>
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
<div class="modal fade" id="confirmDeleteGstModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-body text-center p-4">
                <div class="bg-danger bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                    style="width: 80px; height: 80px;">
                    <i class="bi bi-exclamation-triangle-fill text-danger fs-1"></i>
                </div>
                <h5 class="fw-bold text-dark mb-2">Confirm Delete</h5>
                <p class="text-muted mb-4">Are you sure you want to delete this GST record? This action cannot be
                    undone.</p>
                <div class="d-flex gap-2 justify-content-center">
                    <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger px-4" id="btnConfirmDeleteGst"
                        onclick="confirmDeleteGstNow()">Delete</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ============ MESSAGE MODAL ============ -->
<div class="modal fade" id="gstMessageModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header pb-3" id="gstMessageModalHeader">
                <h5 class="modal-title fw-bold" id="gstMessageModalTitle">Message</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <p class="mb-0" id="gstMessageModalBody"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary px-4" id="gstMessageModalOkBtn"
                    data-bs-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>

<script>
    /* =========================================================
       BASE_URL — guaranteed trailing slash
       ========================================================= */
    var GST_BASE_URL = '<?php echo rtrim(base_url(), "/") . "/"; ?>';

    /* =========================================================
       Bootstrap modal helpers
       ========================================================= */
    function showGstBootstrapModal(id) {
        var el = document.getElementById(id);
        if (!el) { console.error('Modal not found:', id); return; }
        if (typeof bootstrap === 'undefined' || !bootstrap.Modal) {
            console.error('Bootstrap JS not loaded — cannot show modal:', id); return;
        }
        try { bootstrap.Modal.getOrCreateInstance(el).show(); }
        catch (err) { console.error('showGstBootstrapModal error:', err); }
    }

    function hideGstBootstrapModal(id) {
        var el = document.getElementById(id);
        if (!el) return;
        if (typeof bootstrap === 'undefined' || !bootstrap.Modal) return;
        try { var inst = bootstrap.Modal.getInstance(el); if (inst) inst.hide(); }
        catch (err) { console.error('hideGstBootstrapModal error:', err); }
    }

    /* =========================================================
       Message Modal helper (replaces alert())
       ========================================================= */
    var _gstMessageRedirectUrl = null;

    window.showGstMessage = function (type, title, message, redirectUrl) {
        _gstMessageRedirectUrl = redirectUrl || null;
        var header = document.getElementById('gstMessageModalHeader');
        var ttlEl = document.getElementById('gstMessageModalTitle');
        var bodyEl = document.getElementById('gstMessageModalBody');
        var okBtn = document.getElementById('gstMessageModalOkBtn');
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
        showGstBootstrapModal('gstMessageModal');
    };

    document.addEventListener('DOMContentLoaded', function () {
        var modalEl = document.getElementById('gstMessageModal');
        if (!modalEl) return;
        modalEl.addEventListener('hidden.bs.modal', function () {
            if (_gstMessageRedirectUrl) {
                var url = _gstMessageRedirectUrl;
                _gstMessageRedirectUrl = null;
                window.location.replace(url);
            }
        });
    });

    /* =========================================================
       Open View Modal
       ========================================================= */
    function openViewGstModal(id) {
        if (!id) { showGstMessage('error', 'Error', 'Invalid GST ID'); return; }
        $.ajax({
            url: GST_BASE_URL + 'gst/view/' + id,
            type: 'GET', dataType: 'json', cache: false
        }).done(function (res) {
            if (res && res.status === 'success' && res.data) {
                var d = res.data;
                $('#view_gst').text(d.gst || '');
                $('#view_gst_available').text(d.gst_available || '');
                $('#view_gst_created').text(d.gst_created || '');
                showGstBootstrapModal('viewGstModal');
            } else {
                showGstMessage('error', 'Error', (res && res.message) ? res.message : 'Unable to fetch details');
            }
        }).fail(function (xhr) {
            console.error('View GST AJAX failed:', xhr.status, xhr.responseText);
            showGstMessage('error', 'Error', 'Server error ' + xhr.status + ' while fetching GST.');
        });
    }

    /* =========================================================
       Open Edit Modal
       ========================================================= */
    function openEditGstModal(id) {
        if (!id) { showGstMessage('error', 'Error', 'Invalid GST ID'); return; }
        $.ajax({
            url: GST_BASE_URL + 'gst/view/' + id,
            type: 'GET', dataType: 'json', cache: false
        }).done(function (res) {
            if (res && res.status === 'success' && res.data) {
                var d = res.data;
                $('#edit_gst_id').val(d.gst_id);
                $('#edit_gst').val(d.gst);
                $('#edit_gst_available').val(d.gst_available);
                showGstBootstrapModal('editGstModal');
            } else {
                showGstMessage('error', 'Error', (res && res.message) ? res.message : 'Unable to fetch details');
            }
        }).fail(function (xhr) {
            console.error('Edit-load GST AJAX failed:', xhr.status, xhr.responseText);
            showGstMessage('error', 'Error', 'Server error ' + xhr.status + ' while loading GST.');
        });
    }

    /* =========================================================
       Delete — open confirm + execute
       ========================================================= */
    var _gstDeleteId = null;

    function openDeleteGstModal(id) {
        if (!id) { showGstMessage('error', 'Error', 'Invalid GST ID'); return; }
        _gstDeleteId = id;
        showGstBootstrapModal('confirmDeleteGstModal');
    }

    function confirmDeleteGstNow() {
        if (!_gstDeleteId) { showGstMessage('error', 'Error', 'No GST selected for deletion.'); return; }
        var id = _gstDeleteId;
        try { hideGstBootstrapModal('confirmDeleteGstModal'); } catch (e) { }
        $.ajax({
            url: GST_BASE_URL + 'gst/delete/' + encodeURIComponent(id),
            type: 'POST', dataType: 'json', cache: false
        }).done(function (res) {
            if (res && res.status === 'success') {
                _gstDeleteId = null;
                showGstMessage('success', 'Deleted', res.message || 'GST deleted successfully.',
                    GST_BASE_URL + 'gst');
            } else {
                showGstMessage('error', 'Delete Failed', (res && res.message) ? res.message : 'Failed to delete GST.');
            }
        }).fail(function (xhr) {
            console.error('Delete GST AJAX failed:', xhr.status, xhr.responseText);
            showGstMessage('error', 'Error', 'Server error ' + xhr.status + ' while deleting.');
        });
    }

    /* =========================================================
       Form Submit Handlers
       ========================================================= */
    function submitAddGst(e) {
        if (e) e.preventDefault();
        $.ajax({
            url: GST_BASE_URL + 'gst/add',
            type: 'POST', data: $('#addGstForm').serialize(), dataType: 'json', cache: false
        }).done(function (res) {
            if (res && res.status === 'success') {
                hideGstBootstrapModal('addGstModal');
                $('#addGstForm')[0].reset();
                showGstMessage('success', 'Success', res.message, GST_BASE_URL + 'gst');
            } else {
                showGstMessage('error', 'Error', (res && res.message) ? res.message : 'Failed to add');
            }
        }).fail(function (xhr) {
            console.error('Add GST AJAX failed:', xhr.status, xhr.responseText);
            showGstMessage('error', 'Error', 'Server error ' + xhr.status + ' while adding.');
        });
        return false;
    }

    function submitEditGst(e) {
        if (e) e.preventDefault();
        var id = $('#edit_gst_id').val();
        if (!id) { showGstMessage('error', 'Error', 'Missing GST ID'); return false; }
        $.ajax({
            url: GST_BASE_URL + 'gst/edit/' + encodeURIComponent(id),
            type: 'POST', data: $('#editGstForm').serialize(), dataType: 'json', cache: false
        }).done(function (res) {
            if (res && res.status === 'success') {
                hideGstBootstrapModal('editGstModal');
                showGstMessage('success', 'Success', res.message, GST_BASE_URL + 'gst');
            } else {
                showGstMessage('error', 'Error', (res && res.message) ? res.message : 'Failed to update');
            }
        }).fail(function (xhr) {
            console.error('Edit-save GST AJAX failed:', xhr.status, xhr.responseText);
            showGstMessage('error', 'Error', 'Server error ' + xhr.status + ' while updating.');
        });
        return false;
    }

    /* =========================================================
       UNIFIED FILTER + SEARCH
       ========================================================= */
    function applyGstFilters() {
        var search = (($('#searchGst').val() || '').toString()).toLowerCase().trim();
        var availability = ($('#filterAvailability').val() || '').toString().trim();

        var visibleCount = 0;

        $('#gstTableBody tr.gst-row').each(function () {
            var $row = $(this);
            var rowSearch = ($row.attr('data-search') || '').toLowerCase();
            var rowAvailability = ($row.attr('data-availability') || '').toString();

            var matchSearch = !search || rowSearch.indexOf(search) > -1;
            var matchAvailability = !availability || rowAvailability === availability;

            var show = matchSearch && matchAvailability;
            $row.toggle(show);
            if (show) { visibleCount++; }
        });

        $('#gstTableCount').text(visibleCount + ' record' + (visibleCount !== 1 ? 's' : ''));

        var $emptyRow = $('#gstTableBody tr.empty-row');
        var $noResultRow = $('#gstTableBody tr.no-result-row');

        if (visibleCount === 0) {
            if ($emptyRow.length) { $emptyRow.hide(); }
            if (!$noResultRow.length) {
                $('#gstTableBody').append(
                    '<tr class="no-result-row"><td colspan="4" class="text-center py-4">' +
                    '<i class="bi bi-funnel text-muted me-2"></i>' +
                    '<span class="text-muted">No GST records match your search or filters.</span>' +
                    '</td></tr>'
                );
            }
        } else {
            if ($noResultRow.length) { $noResultRow.remove(); }
            if ($emptyRow.length) { $emptyRow.show(); }
        }
    }

    function resetGstFilters() {
        $('#searchGst').val('');
        $('#filterAvailability').val('');
        applyGstFilters();
    }

    /* =========================================================
       SAFE INIT — jQuery may be loaded in layout/footer AFTER
       this inline script runs. Wait for jQuery, then bind.
       ========================================================= */
    function initGstFilters() {
        applyGstFilters();
        $('#searchGst').off('keyup input').on('keyup input', applyGstFilters);
        $('#filterAvailability').off('change').on('change', applyGstFilters);
        $('#btnResetGstFilters').off('click').on('click', resetGstFilters);
    }

    (function waitForJQuery() {
        if (typeof window.jQuery === 'undefined') {
            setTimeout(waitForJQuery, 30);
            return;
        }
        jQuery(function () { initGstFilters(); });
    })();
</script>

<style>
    .gst-header {
        background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
        border-radius: 12px;
        padding: 1rem 1.5rem;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        border: 1px solid #e9ecef;
    }

    .gst-header h2 {
        font-size: 1.3rem;
        letter-spacing: -0.3px;
    }

    .gst-header p {
        font-size: 0.85rem;
        margin-bottom: 0;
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
    }.empty-state { text-align: center; }

    .detail-card { transition: background 0.2s ease; }
    .detail-card:hover { background: #f8f9fa !important; }

    .modal-content.border-0 { border-radius: 16px; }
    .modal-header.bg-gradient-to-r { border-radius: 16px 16px 0 0; }
    .modal-footer.bg-light { border-radius: 0 0 16px 16px; }

    .form-control-lg, .form-select-lg { padding: 0.75rem 1rem; font-size: 0.95rem; }
    .form-label { font-size: 0.875rem; margin-bottom: 0.5rem; }
    .modal-lg { max-width: 700px; }
    .modal-sm { max-width: 400px; }

    @media (max-width: 768px) {
        .gst-header { flex-direction: column; gap: 0.75rem; text-align: center; }
        .gst-header h2 { font-size: 1.15rem; }
        .gst-header .btn { width: 100%; justify-content: center; }
        .modal-lg { max-width: 90%; margin: 1rem auto; }
        .btn-action { width: 32px; height: 32px; font-size: 0.85rem; }
    }

    .bg-gradient-to-r { background: linear-gradient(to right, var(--gradient-start), var(--gradient-end)); }
    .from-primary { --gradient-start: #0d6efd; --gradient-end: #6610f2; }
    .from-warning { --gradient-start: #ffc107; --gradient-end: #fd7e14; }
    .from-success { --gradient-start: #198754; --gradient-end: #20c997; }
    .from-indigo  { --gradient-end: #6610f2; }
    .from-orange  { --gradient-end: #fd7e14; }
    .from-green   { --gradient-end: #20c997; }
</style>