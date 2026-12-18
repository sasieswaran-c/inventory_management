<?php
$is_superadmin = (isset($user_role) && $user_role === 'Superadmin');
?>
<!-- ============ PAGE HEADER ============ -->
<div class="customer-header mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center">
        <div>
            <h2 class="fw-bold text-dark mb-1"><i class="bi bi-tags me-2 text-primary"></i>Category Management
            </h2>
            <p class="text-muted mb-0">Manage categories with availability type.</p>
        </div>
        <button type="button" class="btn btn-sm" data-bs-toggle="modal" style="background: linear-gradient(180deg, #08275a 0%); color: white;" data-bs-target="#addCategoryModal">
            <i class="bi bi-plus-lg me-2"></i>Add Category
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
                    <input type="text" id="searchCategory"
                        class="form-control form-control-sm border-0 bg-transparent ps-0"
                        placeholder="Search by category name or availability...">
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <select id="filterAvailability" class="form-select form-select-sm">
                    <option value="">All Availability</option>
                    <option value="Available">Available</option>
                    <option value="Not Available">Not Available</option>
                </select>
            </div>

            <?php if ($is_superadmin): ?>
                <div class="col-lg-3 col-md-6">
                    <select id="filterSiteCode" class="form-select form-select-sm">
                        <option value="">All Site Codes</option>
                        <?php if (!empty($site_codes_for_dropdown)): ?>
                            <?php foreach ($site_codes_for_dropdown as $sc): ?>
                                <?php
                                $sc_value = is_array($sc) ? ($sc['site_code'] ?? '') : ($sc->site_code ?? '');
                                ?>
                                <option value="<?php echo htmlspecialchars($sc_value); ?>">
                                    <?php echo htmlspecialchars($sc_value); ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
            <?php else: ?>
                <div class="col-lg-3 col-md-6"></div>
            <?php endif; ?>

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
        <span class="text-dark fw-semibold"><i class="bi bi-table me-2 text-muted"></i>Category Records</span>
        <span class="badge bg-primary text-white" id="categoryTableCount">0</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="categoryTable">
                <thead class="table-light">
                    <tr>
                        <th class="fw-semibold text-dark">Category</th>
                        <?php if ($is_superadmin): ?>
                            <th class="fw-semibold text-dark">Site Code</th>
                        <?php endif; ?>
                        <th class="fw-semibold text-dark" style="display: none;">Availability</th>
                        <th style="display: none;" class="fw-semibold text-dark">Created</th>
                        <th class="fw-semibold text-dark text-end">Actions</th>
                    </tr>
                </thead>
                <tbody id="categoryTableBody">
                    <?php if (!empty($categories)): ?>
                        <?php foreach ($categories as $cat): ?>
                            <?php
                            $attr_search = strtolower(trim(
                                $cat->category_name . ' ' .
                                $cat->category_availabltity . ' ' .
                                ($cat->site_code ?? '')
                            ));
                            $is_available = ($cat->category_availabltity == 'Available');
                            ?>
                            <tr class="category-row" data-site-code="<?php echo htmlspecialchars($cat->site_code ?? ''); ?>"
                                data-availability="<?php echo htmlspecialchars($cat->category_availabltity); ?>"
                                data-search="<?php echo htmlspecialchars($attr_search); ?>">
                                <td>
                                    <div class="d-flex align-items-center">
                                        <span class="avatar-circle me-2">
                                            <?php echo strtoupper(substr($cat->category_name, 0, 1)); ?>
                                        </span>
                                        <span class="fw-medium text-dark">
                                            <?php echo htmlspecialchars($cat->category_name); ?>
                                        </span>
                                    </div>
                                </td>
                                <?php if ($is_superadmin): ?>
                                    <td>
                                        <span class="badge bg-light text-dark border fw-medium">
                                            <i class="bi bi-geo-alt me-1 text-muted"></i>
                                            <?php echo htmlspecialchars($cat->site_code ?? 'N/A'); ?>
                                        </span>
                                    </td>
                                <?php endif; ?>
                                <td style="display: none;">
                                    <span
                                        class="badge bg-<?php echo $is_available ? 'success' : 'secondary'; ?> badge-availability">
                                        <i
                                            class="bi bi-<?php echo $is_available ? 'check-circle-fill' : 'x-circle-fill'; ?> me-1"></i>
                                        <?php echo htmlspecialchars($cat->category_availabltity); ?>
                                    </span>
                                </td>
                                <td style="display: none;">
                                    <span
                                        class="text-muted small"><?php echo htmlspecialchars($cat->category_created); ?></span>
                                </td>
                                <td class="text-end">
                                    <button type="button" class="btn btn-outline-primary btn-sm btn-action me-1"
                                        style="display: none;"
                                        onclick="openViewCategoryModal(<?php echo (int) $cat->category_id; ?>)"
                                        title="View Details">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <button type="button" class="btn btn-outline-warning btn-sm btn-action me-1"
                                        onclick="openEditCategoryModal(<?php echo (int) $cat->category_id; ?>)" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <button type="button" class="btn btn-outline-danger btn-sm btn-action"
                                        onclick="openDeleteCategoryModal(<?php echo (int) $cat->category_id; ?>)"
                                        title="Delete">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr class="empty-row">
                            <td colspan="<?php echo $is_superadmin ? 5 : 4; ?>" class="text-center py-5">
                                <div class="empty-state">
                                    <i class="bi bi-inbox fs-1 text-muted mb-3"></i>
                                    <h5 class="text-muted fw-medium">No categories found</h5>
                                    <p class="text-muted small">Get started by adding your first category.</p>
                                    <button type="button" class="btn btn-primary mt-3" data-bs-toggle="modal"
                                        data-bs-target="#addCategoryModal">
                                        <i class="bi bi-plus-lg me-2"></i>Add Category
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

<!-- ============ ADD CATEGORY MODAL ============ -->
<div class="modal fade" id="addCategoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-gradient-to-r from-primary to-indigo text-white border-0 pb-3">
                <h5 class="modal-title fw-bold"><i class="bi bi-tag me-2"></i>Add Category</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form id="addCategoryForm" method="post" action="<?php echo base_url('category/add'); ?>" autocomplete="off"
                onsubmit="return submitAddCategory(event)">
                <div class="modal-body p-4">

                    <?php if ($is_superadmin): ?>
                        <div class="row g-3 mb-3">
                            <div class="col-md-12">
                                <label class="form-label fw-semibold text-dark">Site Code <span
                                        class="text-danger">*</span></label>
                                <select class="form-select form-control-lg" name="site_code" id="add_site_code" required>
                                    <option value="">Select Site Code</option>
                                    <?php if (!empty($site_codes_for_dropdown)): ?>
                                        <?php foreach ($site_codes_for_dropdown as $sc): ?>
                                            <?php
                                            $sc_value = is_array($sc) ? ($sc['site_code'] ?? '') : ($sc->site_code ?? '');
                                            ?>
                                            <option value="<?php echo htmlspecialchars($sc_value); ?>">
                                                <?php echo htmlspecialchars($sc_value); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div id="categoryRows"></div>
                    <div class="mt-2">
                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="addCategoryRow()">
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

<!-- ============ EDIT CATEGORY MODAL ============ -->
<div class="modal fade" id="editCategoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-gradient-to-r from-warning to-orange text-white border-0 pb-3">
                <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Edit Category</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form id="editCategoryForm" method="post" action="#" autocomplete="off"
                onsubmit="return submitEditCategory(event)">
                <div class="modal-body p-4">
                    <input type="hidden" name="category_id" id="edit_category_id">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Category Name <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-lg" name="category_name"
                                id="edit_category_name" maxlength="50" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Category Availability <span
                                    class="text-danger">*</span></label>
                            <select class="form-select form-control-lg" name="category_availability"
                                id="edit_category_availability" required>
                                <option value="Available">Available</option>
                                <option value="Not Available">Not Available</option>
                            </select>
                        </div>

                        <?php if ($is_superadmin): ?>
                            <div class="col-md-12">
                                <label class="form-label fw-semibold text-dark">Site Code <span
                                        class="text-danger">*</span></label>
                                <select class="form-select form-control-lg" name="site_code" id="edit_site_code" required>
                                    <option value="">Select Site Code</option>
                                    <?php if (!empty($site_codes_for_dropdown)): ?>
                                        <?php foreach ($site_codes_for_dropdown as $sc): ?>
                                            <?php
                                            $sc_value = is_array($sc) ? ($sc['site_code'] ?? '') : ($sc->site_code ?? '');
                                            ?>
                                            <option value="<?php echo htmlspecialchars($sc_value); ?>">
                                                <?php echo htmlspecialchars($sc_value); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                        <?php endif; ?>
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

<!-- ============ VIEW CATEGORY MODAL ============ -->
<div class="modal fade" id="viewCategoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-gradient-to-r from-success to-green text-white border-0 pb-3">
                <h5 class="modal-title fw-bold"><i class="bi bi-info-circle me-2"></i>Category Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="detail-card p-3 bg-light rounded-3 border-0">
                            <label class="form-label fw-semibold text-muted small text-uppercase">Category Name</label>
                            <p class="fw-bold text-dark mb-0" id="view_category_name"></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="detail-card p-3 bg-light rounded-3 border-0">
                            <label class="form-label fw-semibold text-muted small text-uppercase">Category
                                Availability</label>
                            <p class="fw-bold text-dark mb-0" id="view_category_availability"></p>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="detail-card p-3 bg-light rounded-3 border-0">
                            <label class="form-label fw-semibold text-muted small text-uppercase">Created</label>
                            <p class="fw-bold text-dark mb-0" id="view_category_created"></p>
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

<!-- ============ CONFIRM DELETE CATEGORY MODAL ============ -->
<div class="modal fade" id="confirmDeleteCategoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-body text-center p-4">
                <div class="bg-danger bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                    style="width: 80px; height: 80px;">
                    <i class="bi bi-exclamation-triangle-fill text-danger fs-1"></i>
                </div>
                <h5 class="fw-bold text-dark mb-2">Confirm Delete</h5>
                <p class="text-muted mb-4">Are you sure you want to delete this category? This action cannot be undone.
                </p>
                <div class="d-flex gap-2 justify-content-center">
                    <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger px-4" id="btnConfirmDeleteCategory"
                        onclick="confirmDeleteCategoryNow()">Delete</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ============ MESSAGE MODAL ============ -->
<div class="modal fade" id="categoryMessageModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header pb-3" id="categoryMessageModalHeader">
                <h5 class="modal-title fw-bold" id="categoryMessageModalTitle">Message</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <p class="mb-0" id="categoryMessageModalBody"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary px-4" id="categoryMessageModalOkBtn"
                    data-bs-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>

<script>
    var CATEGORY_BASE_URL = '<?php echo rtrim(base_url(), "/") . "/"; ?>';
    var CATEGORY_USER_ROLE = '<?php echo isset($user_role) ? $user_role : ""; ?>';

    function showCategoryBootstrapModal(id) {
        var el = document.getElementById(id);
        if (!el) return;
        if (typeof bootstrap === 'undefined' || !bootstrap.Modal) return;
        try { bootstrap.Modal.getOrCreateInstance(el).show(); } catch (err) { console.error(err); }
    }
    function hideCategoryBootstrapModal(id) {
        var el = document.getElementById(id);
        if (!el) return;
        if (typeof bootstrap === 'undefined' || !bootstrap.Modal) return;
        try { var i = bootstrap.Modal.getInstance(el); if (i) i.hide(); } catch (err) { console.error(err); }
    }

    var _categoryMessageRedirectUrl = null;
    window.showCategoryMessage = function (type, title, message, redirectUrl) {
        _categoryMessageRedirectUrl = redirectUrl || null;
        var header = document.getElementById('categoryMessageModalHeader');
        var ttlEl = document.getElementById('categoryMessageModalTitle');
        var bodyEl = document.getElementById('categoryMessageModalBody');
        var okBtn = document.getElementById('categoryMessageModalOkBtn');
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
        showCategoryBootstrapModal('categoryMessageModal');
    };

    document.addEventListener('DOMContentLoaded', function () {
        var m = document.getElementById('categoryMessageModal');
        if (!m) return;
        m.addEventListener('hidden.bs.modal', function () {
            if (_categoryMessageRedirectUrl) {
                var url = _categoryMessageRedirectUrl;
                _categoryMessageRedirectUrl = null;
                window.location.replace(url);
            }
        });
    });

    function addCategoryRow(nameVal, availVal) {
        var container = document.getElementById('categoryRows');
        var row = document.createElement('div');
        row.className = 'row g-2 category-row-item mb-2';
        row.innerHTML =
            '<div class="col-md-6">' +
            '<input type="text" class="form-control form-control-lg category-name-input" ' +
            'name="category_name[]" maxlength="50" placeholder="e.g. Electronics" ' +
            'value="' + (nameVal ? escapeAttr(nameVal) : '') + '">' +
            '</div>' +
            '<div class="col-md-5">' +
            '<select class="form-select form-control-lg category-avail-input" name="category_availability[]">' +
            '<option value="">Select Type</option>' +
            '<option value="Available"' + (availVal === 'Available' ? ' selected' : '') + '>Available</option>' +
            '<option value="Not Available"' + (availVal === 'Not Available' ? ' selected' : '') + '>Not Available</option>' +
            '</select>' +
            '</div>' +
            '<div class="col-md-1 d-flex align-items-center">' +
            '<button type="button" class="btn btn-outline-danger btn-sm" onclick="removeCategoryRow(this)" title="Remove">' +
            '<i class="bi bi-trash3"></i>' +
            '</button>' +
            '</div>';
        container.appendChild(row);
    }

    function escapeAttr(s) {
        return String(s).replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    }

    function removeCategoryRow(btn) {
        var c = document.getElementById('categoryRows');
        if (c.querySelectorAll('.category-row-item').length <= 1) {
            showCategoryMessage('warning', 'Cannot Remove', 'At least one category row is required.');
            return;
        }
        var r = btn.closest('.category-row-item');
        if (r) r.remove();
    }

    function openViewCategoryModal(id) {
        if (!id) return;
        $.ajax({
            url: CATEGORY_BASE_URL + 'category/view/' + id,
            type: 'GET', dataType: 'json', cache: false
        }).done(function (res) {
            if (res && res.status === 'success' && res.data) {
                var d = res.data;
                $('#view_category_name').text(d.category_name || '');
                $('#view_category_availability').text(d.category_availabltity || '');
                $('#view_category_created').text(d.category_created || '');
                showCategoryBootstrapModal('viewCategoryModal');
            } else {
                showCategoryMessage('error', 'Error', (res && res.message) ? res.message : 'Unable to fetch details');
            }
        }).fail(function (xhr) {
            showCategoryMessage('error', 'Error', 'Server error ' + xhr.status + ' while fetching category.');
        });
    }

    function openEditCategoryModal(id) {
        if (!id) return;
        $.ajax({
            url: CATEGORY_BASE_URL + 'category/view/' + id,
            type: 'GET', dataType: 'json', cache: false
        }).done(function (res) {
            if (res && res.status === 'success' && res.data) {
                var d = res.data;
                $('#edit_category_id').val(d.category_id);
                $('#edit_category_name').val(d.category_name);
                $('#edit_category_availability').val(d.category_availabltity);
                if ($('#edit_site_code').length) {
                    var cur = d.site_code || '';
                    if (cur && !$('#edit_site_code').find('option[value="' + cur + '"]').length) {
                        $('#edit_site_code').append('<option value="' + escapeAttr(cur) + '">' + escapeAttr(cur) + ' (current)</option>');
                    }
                    $('#edit_site_code').val(cur);
                }
                showCategoryBootstrapModal('editCategoryModal');
            } else {
                showCategoryMessage('error', 'Error', (res && res.message) ? res.message : 'Unable to fetch details');
            }
        }).fail(function (xhr) {
            showCategoryMessage('error', 'Error', 'Server error ' + xhr.status + ' while loading category.');
        });
    }

    var _categoryDeleteId = null;
    function openDeleteCategoryModal(id) {
        if (!id) return;
        _categoryDeleteId = id;
        showCategoryBootstrapModal('confirmDeleteCategoryModal');
    }
    function confirmDeleteCategoryNow() {
        if (!_categoryDeleteId) return;
        var id = _categoryDeleteId;
        try { hideCategoryBootstrapModal('confirmDeleteCategoryModal'); } catch (e) { }
        $.ajax({
            url: CATEGORY_BASE_URL + 'category/delete/' + encodeURIComponent(id),
            type: 'POST', dataType: 'json', cache: false
        }).done(function (res) {
            if (res && res.status === 'success') {
                _categoryDeleteId = null;
                showCategoryMessage('success', 'Deleted', res.message || 'Category deleted successfully.',
                    CATEGORY_BASE_URL + 'category');
            } else {
                showCategoryMessage('error', 'Delete Failed', (res && res.message) ? res.message : 'Failed to delete category.');
            }
        }).fail(function (xhr) {
            showCategoryMessage('error', 'Error', 'Server error ' + xhr.status + ' while deleting category.');
        });
    }

    function submitAddCategory(e) {
        if (e) e.preventDefault();
        if (CATEGORY_USER_ROLE === 'Superadmin' && !$('#add_site_code').val()) {
            showCategoryMessage('error', 'Error', 'Please select a Site Code.');
            return false;
        }
        var rows = document.querySelectorAll('#categoryRows .category-row-item');
        var hasRow = false;
        for (var i = 0; i < rows.length; i++) {
            var n = rows[i].querySelector('.category-name-input').value.trim();
            var a = rows[i].querySelector('.category-avail-input').value;
            if (n !== '' || a !== '') {
                hasRow = true;
                if (n === '') { showCategoryMessage('error', 'Error', 'Row ' + (i + 1) + ': Category Name is required.'); return false; }
                if (a === '') { showCategoryMessage('error', 'Error', 'Row ' + (i + 1) + ': Category Availability is required.'); return false; }
            }
        }
        if (!hasRow) {
            showCategoryMessage('error', 'Error', 'Please provide at least one category to insert.');
            return false;
        }
        $.ajax({
            url: CATEGORY_BASE_URL + 'category/add',
            type: 'POST', data: $('#addCategoryForm').serialize(), dataType: 'json', cache: false
        }).done(function (res) {
            if (res && res.status === 'success') {
                hideCategoryBootstrapModal('addCategoryModal');
                showCategoryMessage('success', 'Success', res.message, CATEGORY_BASE_URL + 'category');
            } else {
                showCategoryMessage('error', 'Error', (res && res.message) ? res.message : 'Failed to add category');
            }
        }).fail(function (xhr) {
            showCategoryMessage('error', 'Error', 'Server error ' + xhr.status + ' while adding category.');
        });
        return false;
    }

    function submitEditCategory(e) {
        if (e) e.preventDefault();
        var id = $('#edit_category_id').val();
        if (!id) { showCategoryMessage('error', 'Error', 'Missing category ID'); return false; }
        if (CATEGORY_USER_ROLE === 'Superadmin' && !$('#edit_site_code').val()) {
            showCategoryMessage('error', 'Error', 'Please select a Site Code.');
            return false;
        }
        $.ajax({
            url: CATEGORY_BASE_URL + 'category/edit/' + encodeURIComponent(id),
            type: 'POST', data: $('#editCategoryForm').serialize(), dataType: 'json', cache: false
        }).done(function (res) {
            if (res && res.status === 'success') {
                hideCategoryBootstrapModal('editCategoryModal');
                showCategoryMessage('success', 'Success', res.message, CATEGORY_BASE_URL + 'category');
            } else {
                showCategoryMessage('error', 'Error', (res && res.message) ? res.message : 'Failed to update category');
            }
        }).fail(function (xhr) {
            showCategoryMessage('error', 'Error', 'Server error ' + xhr.status + ' while updating category.');
        });
        return false;
    }

    function applyCategoryFilters() {
        var search = (($('#searchCategory').val() || '').toString()).toLowerCase().trim();
        var availability = ($('#filterAvailability').val() || '').toString().trim();
        var siteCode = ($('#filterSiteCode').length ? ($('#filterSiteCode').val() || '') : '').toString().trim();
        var visibleCount = 0;
        $('#categoryTableBody tr.category-row').each(function () {
            var $row = $(this);
            var rowSearch = ($row.attr('data-search') || '').toLowerCase();
            var rowAvailability = ($row.attr('data-availability') || '').toString();
            var rowSiteCode = ($row.attr('data-site-code') || '').toString();
            var matchSearch = !search || rowSearch.indexOf(search) > -1;
            var matchAvailability = !availability || rowAvailability === availability;
            var matchSiteCode = !siteCode || rowSiteCode === siteCode;
            var show = matchSearch && matchAvailability && matchSiteCode;
            $row.toggle(show);
            if (show) { visibleCount++; }
        });
        $('#categoryTableCount').text(visibleCount + ' record' + (visibleCount !== 1 ? 's' : ''));
        var $emptyRow = $('#categoryTableBody tr.empty-row');
        var $noResultRow = $('#categoryTableBody tr.no-result-row');
        var colspan = $('#categoryTable thead tr th').length;
        if (visibleCount === 0) {
            if ($emptyRow.length) $emptyRow.hide();
            if (!$noResultRow.length) {
                $('#categoryTableBody').append(
                    '<tr class="no-result-row"><td colspan="' + colspan + '" class="text-center py-4">' +
                    '<i class="bi bi-funnel text-muted me-2"></i>' +
                    '<span class="text-muted">No categories match your search or filters.</span>' +
                    '</td></tr>'
                );
            }
        } else {
            if ($noResultRow.length) $noResultRow.remove();
            if ($emptyRow.length) $emptyRow.show();
        }
    }

    function resetCategoryFilters() {
        $('#searchCategory').val('');
        $('#filterAvailability').val('');
        if ($('#filterSiteCode').length) $('#filterSiteCode').val('');
        applyCategoryFilters();
    }

    function initCategoryFilters() {
        applyCategoryFilters();
        $('#searchCategory').off('keyup input').on('keyup input', applyCategoryFilters);
        $('#filterAvailability').off('change').on('change', applyCategoryFilters);
        $('#filterSiteCode').off('change').on('change', applyCategoryFilters);
        $('#btnResetFilters').off('click').on('click', resetCategoryFilters);
    }

    (function initAddRowsOnOpen() {
        document.addEventListener('DOMContentLoaded', function () {
            var addModal = document.getElementById('addCategoryModal');
            if (!addModal) return;
            addModal.addEventListener('shown.bs.modal', function () {
                var container = document.getElementById('categoryRows');
                if (container.querySelectorAll('.category-row-item').length === 0) {
                    addCategoryRow();
                }
            });
        });
    })();

    (function waitForJQuery() {
        if (typeof window.jQuery === 'undefined') {
            setTimeout(waitForJQuery, 30);
            return;
        }
        jQuery(function () { initCategoryFilters(); });
    })();
</script>

<style>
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