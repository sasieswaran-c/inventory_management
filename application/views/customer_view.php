<!-- ============ PAGE HEADER ============ -->
<div class="customer-header mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center">
        <div>
            <h2 class="fw-bold text-dark mb-1"><i class="bi bi-person-vcard me-2 text-primary"></i>Customer Management
            </h2>
            <p class="text-muted mb-0">Manage customers with contact details and availability type.</p>
        </div>
        <button type="button" class="btn btn-sm" data-bs-toggle="modal" style="background: linear-gradient(180deg, #08275a 0%); color: white;" data-bs-target="#addCustomerModal">
            <i class="bi bi-plus-lg me-2"></i>Add Customer
        </button>
    </div>
</div>

<!-- ============ SEARCH + FILTERS ============ -->
<div class="card bg-white shadow-sm border-0 mb-4">
    <div class="card-body p-3">
        <div class="row g-2 align-items-center">
            <!-- Search box -->
            <div class="col-lg-5 col-md-12">
                <div class="d-flex align-items-center bg-light rounded px-3 py-2">
                    <i class="bi bi-search text-muted me-2"></i>
                    <input type="text" id="searchCustomer" class="form-control form-control-sm border-0 bg-transparent ps-0"
                        placeholder="Search by name, number, address or pincode...">
                </div>
            </div>

            <!-- Availability filter (shown for everyone) -->
            <div class="col-lg-3 col-md-6">
                <select id="filterAvailability" class="form-select form-select-sm">
                    <option value="">All Availability</option>
                    <option value="Call">Call</option>
                    <option value="Message">Message</option>
                </select>
            </div>

            <!-- Site code filter (Superadmin only) -->
            <?php if (isset($user_role) && $user_role === 'Superadmin'): ?>
                <div class="col-lg-3 col-md-6">
                    <select id="filterSiteCode" class="form-select form-select-sm">
                        <option value="">All Site Codes</option>
                        <?php if (!empty($all_site_codes)): ?>
                            <?php foreach ($all_site_codes as $sc): ?>
                                <?php
                                // Support both object and array row types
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

            <!-- Reset button -->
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
        <span class="text-dark fw-semibold"><i class="bi bi-table me-2 text-muted"></i>Customer Records</span>
        <span class="badge bg-primary text-white" id="customerTableCount">0</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="customerTable">
                <thead class="table-light">
                    <tr>
                        <th class="fw-semibold text-dark">Customer</th>
                        <th class="fw-semibold text-dark">Number</th>
                        <th class="fw-semibold text-dark">Address</th>
                        <th class="fw-semibold text-dark">Pincode</th>
                        <th class="fw-semibold text-dark">Availability</th>
                        <th class="fw-semibold text-dark text-end">Actions</th>
                    </tr>
                </thead>
                <tbody id="customerTableBody">
                    <?php if (!empty($customers)): ?>
                        <?php foreach ($customers as $c): ?>
                            <?php
                            $attr_search = strtolower(trim(
                                $c->customer_name . ' ' .
                                $c->customer_number . ' ' .
                                $c->address . ' ' .
                                $c->pincode . ' ' .
                                ($c->site_code ?? '')
                            ));
                            ?>
                            <tr class="customer-row" data-status="<?php echo htmlspecialchars($c->customer_deleted); ?>"
                                data-site-code="<?php echo htmlspecialchars($c->site_code ?? 'N/A'); ?>"
                                data-availability="<?php echo htmlspecialchars($c->availability_type); ?>"
                                data-search="<?php echo htmlspecialchars($attr_search); ?>">
                                <td>
                                    <div class="d-flex align-items-center">
                                        <span class="avatar-circle me-2">
                                            <?php echo strtoupper(substr($c->customer_name, 0, 1)); ?>
                                        </span>
                                        <span class="fw-medium text-dark">
                                            <?php echo htmlspecialchars($c->customer_name); ?>
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <span class="text-dark fw-medium">
                                        <i class="bi bi-telephone me-1 text-muted"></i>
                                        <?php echo htmlspecialchars($c->customer_number); ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="text-muted small"><?php echo htmlspecialchars($c->address); ?></span>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border fw-medium">
                                        <?php echo htmlspecialchars($c->pincode); ?>
                                    </span>
                                </td>
                                <td>
                                    <span
                                        class="badge bg-<?php echo ($c->availability_type == 'Call') ? 'success' : 'info'; ?> badge-availability">
                                        <i
                                            class="bi bi-<?php echo ($c->availability_type == 'Call') ? 'telephone-fill' : 'chat-dots-fill'; ?> me-1"></i>
                                        <?php echo htmlspecialchars($c->availability_type); ?>
                                    </span>
                                </td>
                                <td class="text-end">
                                    <button type="button" class="btn btn-outline-primary btn-sm btn-action me-1"
                                        onclick="openViewCustomerModal(<?php echo (int) $c->customer_id; ?>)"
                                        title="View Details">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <button type="button" class="btn btn-outline-warning btn-sm btn-action me-1"
                                        onclick="openEditCustomerModal(<?php echo (int) $c->customer_id; ?>)" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <button type="button" class="btn btn-outline-danger btn-sm btn-action"
                                        onclick="openDeleteCustomerModal(<?php echo (int) $c->customer_id; ?>)" title="Delete">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr class="empty-row">
                            <td colspan="6" class="text-center py-5">
                                <div class="empty-state">
                                    <i class="bi bi-inbox fs-1 text-muted mb-3"></i>
                                    <h5 class="text-muted fw-medium">No customers found</h5>
                                    <p class="text-muted small">Get started by adding your first customer.</p>
                                    <button type="button" class="btn btn-primary mt-3" data-bs-toggle="modal"
                                        data-bs-target="#addCustomerModal">
                                        <i class="bi bi-plus-lg me-2"></i>Add Customer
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

<!-- ============ ADD CUSTOMER MODAL ============ -->
<div class="modal fade" id="addCustomerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-gradient-to-r from-primary to-indigo text-white border-0 pb-3">
                <h5 class="modal-title fw-bold"><i class="bi bi-person-plus me-2"></i>Add Customer</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form id="addCustomerForm" method="post" action="<?php echo base_url('customer/add'); ?>" autocomplete="off"
                onsubmit="return submitAddCustomer(event)">
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Customer Name <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-lg" name="customer_name"
                                id="add_customer_name" maxlength="50" placeholder="e.g. John Doe" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Customer Number <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-lg" name="customer_number"
                                id="add_customer_number" maxlength="10" placeholder="e.g. 9876543210" required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-semibold text-dark">Address <span
                                    class="text-danger">*</span></label>
                            <textarea class="form-control form-control-lg" name="address" id="add_address"
                                maxlength="255" rows="2" placeholder="Enter full address" required></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Pincode <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-lg" name="pincode" id="add_pincode"
                                maxlength="8" placeholder="e.g. 400001" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Availability Type <span
                                    class="text-danger">*</span></label>
                            <select class="form-select form-control-lg" name="availability_type"
                                id="add_availability_type" required>
                                <option value="">Select Type</option>
                                <option value="Message">Message</option>
                                <option value="Call">Call</option>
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

<!-- ============ EDIT CUSTOMER MODAL ============ -->
<div class="modal fade" id="editCustomerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-gradient-to-r from-warning to-orange text-white border-0 pb-3">
                <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Edit Customer</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form id="editCustomerForm" method="post" action="#" autocomplete="off"
                onsubmit="return submitEditCustomer(event)">
                <div class="modal-body p-4">
                    <input type="hidden" name="customer_id" id="edit_customer_id">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Customer Name <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-lg" name="customer_name"
                                id="edit_customer_name" maxlength="50" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Customer Number <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-lg" name="customer_number"
                                id="edit_customer_number" maxlength="10" required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-semibold text-dark">Address <span
                                    class="text-danger">*</span></label>
                            <textarea class="form-control form-control-lg" name="address" id="edit_address"
                                maxlength="255" rows="2" required></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Pincode <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-lg" name="pincode" id="edit_pincode"
                                maxlength="8" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Availability Type <span
                                    class="text-danger">*</span></label>
                            <select class="form-select form-control-lg" name="availability_type"
                                id="edit_availability_type" required>
                                <option value="Message">Message</option>
                                <option value="Call">Call</option>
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

<!-- ============ VIEW CUSTOMER MODAL ============ -->
<div class="modal fade" id="viewCustomerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-gradient-to-r from-success to-green text-white border-0 pb-3">
                <h5 class="modal-title fw-bold"><i class="bi bi-info-circle me-2"></i>Customer Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="detail-card p-3 bg-light rounded-3 border-0">
                            <label class="form-label fw-semibold text-muted small text-uppercase">Customer Name</label>
                            <p class="fw-bold text-dark mb-0" id="view_customer_name"></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="detail-card p-3 bg-light rounded-3 border-0">
                            <label class="form-label fw-semibold text-muted small text-uppercase">Customer
                                Number</label>
                            <p class="fw-bold text-dark mb-0" id="view_customer_number"></p>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="detail-card p-3 bg-light rounded-3 border-0">
                            <label class="form-label fw-semibold text-muted small text-uppercase">Address</label>
                            <p class="fw-bold text-dark mb-0" id="view_address"></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="detail-card p-3 bg-light rounded-3 border-0">
                            <label class="form-label fw-semibold text-muted small text-uppercase">Pincode</label>
                            <p class="fw-bold text-dark mb-0" id="view_pincode"></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="detail-card p-3 bg-light rounded-3 border-0">
                            <label class="form-label fw-semibold text-muted small text-uppercase">Availability
                                Type</label>
                            <p class="fw-bold text-dark mb-0" id="view_availability_type"></p>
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

<!-- ============ CONFIRM DELETE CUSTOMER MODAL ============ -->
<div class="modal fade" id="confirmDeleteCustomerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-body text-center p-4">
                <div class="bg-danger bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                    style="width: 80px; height: 80px;">
                    <i class="bi bi-exclamation-triangle-fill text-danger fs-1"></i>
                </div>
                <h5 class="fw-bold text-dark mb-2">Confirm Delete</h5>
                <p class="text-muted mb-4">Are you sure you want to delete this customer? This action cannot be undone.
                </p>
                <div class="d-flex gap-2 justify-content-center">
                    <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger px-4" id="btnConfirmDeleteCustomer"
                        onclick="confirmDeleteCustomerNow()">Delete</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ============ MESSAGE MODAL ============ -->
<div class="modal fade" id="customerMessageModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header pb-3" id="customerMessageModalHeader">
                <h5 class="modal-title fw-bold" id="customerMessageModalTitle">Message</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <p class="mb-0" id="customerMessageModalBody"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary px-4" id="customerMessageModalOkBtn"
                    data-bs-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>

<script>
    var CUSTOMER_BASE_URL = '<?php echo rtrim(base_url(), "/") . "/"; ?>';
    var CUSTOMER_USER_ROLE = '<?php echo isset($user_role) ? $user_role : ""; ?>';

    function showCustomerBootstrapModal(id) {
        var el = document.getElementById(id);
        if (!el) { console.error('Modal not found:', id); return; }
        if (typeof bootstrap === 'undefined' || !bootstrap.Modal) {
            console.error('Bootstrap JS not loaded — cannot show modal:', id); return;
        }
        try { bootstrap.Modal.getOrCreateInstance(el).show(); }
        catch (err) { console.error('showCustomerBootstrapModal error:', err); }
    }

    function hideCustomerBootstrapModal(id) {
        var el = document.getElementById(id);
        if (!el) return;
        if (typeof bootstrap === 'undefined' || !bootstrap.Modal) return;
        try { var inst = bootstrap.Modal.getInstance(el); if (inst) inst.hide(); }
        catch (err) { console.error('hideCustomerBootstrapModal error:', err); }
    }

    var _customerMessageRedirectUrl = null;

    window.showCustomerMessage = function (type, title, message, redirectUrl) {
        _customerMessageRedirectUrl = redirectUrl || null;
        var header = document.getElementById('customerMessageModalHeader');
        var ttlEl = document.getElementById('customerMessageModalTitle');
        var bodyEl = document.getElementById('customerMessageModalBody');
        var okBtn = document.getElementById('customerMessageModalOkBtn');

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
        showCustomerBootstrapModal('customerMessageModal');
    };

    document.addEventListener('DOMContentLoaded', function () {
        var modalEl = document.getElementById('customerMessageModal');
        if (!modalEl) return;
        modalEl.addEventListener('hidden.bs.modal', function () {
            if (_customerMessageRedirectUrl) {
                var url = _customerMessageRedirectUrl;
                _customerMessageRedirectUrl = null;
                window.location.replace(url);
            }
        });
    });

    function openViewCustomerModal(id) {
        if (!id) { showCustomerMessage('error', 'Error', 'Invalid customer ID'); return; }
        $.ajax({
            url: CUSTOMER_BASE_URL + 'customer/view/' + id,
            type: 'GET', dataType: 'json', cache: false
        }).done(function (res) {
            if (res && res.status === 'success' && res.data) {
                var d = res.data;
                $('#view_customer_name').text(d.customer_name || '');
                $('#view_customer_number').text(d.customer_number || '');
                $('#view_address').text(d.address || '');
                $('#view_pincode').text(d.pincode || '');
                $('#view_availability_type').text(d.availability_type || '');
                showCustomerBootstrapModal('viewCustomerModal');
            } else {
                showCustomerMessage('error', 'Error', (res && res.message) ? res.message : 'Unable to fetch details');
            }
        }).fail(function (xhr) {
            console.error('View customer AJAX failed:', xhr.status, xhr.responseText);
            showCustomerMessage('error', 'Error', 'Server error ' + xhr.status + ' while fetching customer.');
        });
    }

    function openEditCustomerModal(id) {
        if (!id) { showCustomerMessage('error', 'Error', 'Invalid customer ID'); return; }
        $.ajax({
            url: CUSTOMER_BASE_URL + 'customer/view/' + id,
            type: 'GET', dataType: 'json', cache: false
        }).done(function (res) {
            if (res && res.status === 'success' && res.data) {
                var d = res.data;
                $('#edit_customer_id').val(d.customer_id);
                $('#edit_customer_name').val(d.customer_name);
                $('#edit_customer_number').val(d.customer_number);
                $('#edit_address').val(d.address);
                $('#edit_pincode').val(d.pincode);
                $('#edit_availability_type').val(d.availability_type);
                showCustomerBootstrapModal('editCustomerModal');
            } else {
                showCustomerMessage('error', 'Error', (res && res.message) ? res.message : 'Unable to fetch details');
            }
        }).fail(function (xhr) {
            console.error('Edit-load customer AJAX failed:', xhr.status, xhr.responseText);
            showCustomerMessage('error', 'Error', 'Server error ' + xhr.status + ' while loading customer.');
        });
    }

    var _customerDeleteId = null;

    function openDeleteCustomerModal(id) {
        if (!id) { showCustomerMessage('error', 'Error', 'Invalid customer ID'); return; }
        _customerDeleteId = id;
        showCustomerBootstrapModal('confirmDeleteCustomerModal');
    }

    function confirmDeleteCustomerNow() {
        if (!_customerDeleteId) {
            showCustomerMessage('error', 'Error', 'No customer selected for deletion.');
            return;
        }
        var id = _customerDeleteId;
        try { hideCustomerBootstrapModal('confirmDeleteCustomerModal'); } catch (e) { }

        $.ajax({
            url: CUSTOMER_BASE_URL + 'customer/delete/' + encodeURIComponent(id),
            type: 'POST', dataType: 'json', cache: false
        }).done(function (res) {
            if (res && res.status === 'success') {
                _customerDeleteId = null;
                showCustomerMessage('success', 'Deleted',
                    res.message || 'Customer deleted successfully.',
                    CUSTOMER_BASE_URL + 'customer');
            } else {
                showCustomerMessage('error', 'Delete Failed',
                    (res && res.message) ? res.message : 'Failed to delete customer.');
            }
        }).fail(function (xhr) {
            console.error('Delete customer AJAX failed:', xhr.status, xhr.responseText);
            showCustomerMessage('error', 'Error', 'Server error ' + xhr.status + ' while deleting customer.');
        });
    }

    function submitAddCustomer(e) {
        if (e) e.preventDefault();
        $.ajax({
            url: CUSTOMER_BASE_URL + 'customer/add',
            type: 'POST', data: $('#addCustomerForm').serialize(), dataType: 'json', cache: false
        }).done(function (res) {
            if (res && res.status === 'success') {
                hideCustomerBootstrapModal('addCustomerModal');
                $('#addCustomerForm')[0].reset();
                showCustomerMessage('success', 'Success', res.message, CUSTOMER_BASE_URL + 'customer');
            } else {
                showCustomerMessage('error', 'Error', (res && res.message) ? res.message : 'Failed to add customer');
            }
        }).fail(function (xhr) {
            console.error('Add customer AJAX failed:', xhr.status, xhr.responseText);
            showCustomerMessage('error', 'Error', 'Server error ' + xhr.status + ' while adding customer.');
        });
        return false;
    }

    function submitEditCustomer(e) {
        if (e) e.preventDefault();
        var id = $('#edit_customer_id').val();
        if (!id) { showCustomerMessage('error', 'Error', 'Missing customer ID'); return false; }
        $.ajax({
            url: CUSTOMER_BASE_URL + 'customer/edit/' + encodeURIComponent(id),
            type: 'POST', data: $('#editCustomerForm').serialize(), dataType: 'json', cache: false
        }).done(function (res) {
            if (res && res.status === 'success') {
                hideCustomerBootstrapModal('editCustomerModal');
                showCustomerMessage('success', 'Success', res.message, CUSTOMER_BASE_URL + 'customer');
            } else {
                showCustomerMessage('error', 'Error', (res && res.message) ? res.message : 'Failed to update customer');
            }
        }).fail(function (xhr) {
            console.error('Edit customer AJAX failed:', xhr.status, xhr.responseText);
            showCustomerMessage('error', 'Error', 'Server error ' + xhr.status + ' while updating customer.');
        });
        return false;
    }

    /* =========================================================
       UNIFIED FILTER + SEARCH
       Works for both Admin (no site-code dropdown) and
       Superadmin (with site-code dropdown). Each row carries
       data-search, data-availability and data-site-code.
       ========================================================= */
    function applyCustomerFilters() {
        var search       = (($('#searchCustomer').val() || '').toString()).toLowerCase().trim();
        var availability = ($('#filterAvailability').val() || '').toString().trim();
        var siteCode     = ($('#filterSiteCode').length ? ($('#filterSiteCode').val() || '') : '').toString().trim();

        var visibleCount = 0;

        $('#customerTableBody tr.customer-row').each(function () {
            var $row = $(this);

            var rowSearch       = ($row.attr('data-search') || '').toLowerCase();
            var rowAvailability = ($row.attr('data-availability') || '').toString();
            var rowSiteCode     = ($row.attr('data-site-code') || '').toString();

            // Search match (substring on combined field)
            var matchSearch = !search || rowSearch.indexOf(search) > -1;

            // Availability match
            var matchAvailability = !availability || rowAvailability === availability;

            // Site code match (Superadmin only sees this control; for Admin
            // siteCode is empty so this is always true)
            var matchSiteCode = !siteCode || rowSiteCode === siteCode;

            var show = matchSearch && matchAvailability && matchSiteCode;
            $row.toggle(show);
            if (show) { visibleCount++; }
        });

        // Update count badge
        $('#customerTableCount').text(visibleCount + ' record' + (visibleCount !== 1 ? 's' : ''));

        // Show / hide the "no results" row
        var $emptyRow = $('#customerTableBody tr.empty-row');
        var $noResultRow = $('#customerTableBody tr.no-result-row');

        if (visibleCount === 0) {
            if ($emptyRow.length) { $emptyRow.hide(); }
            if (!$noResultRow.length) {
                $('#customerTableBody').append(
                    '<tr class="no-result-row"><td colspan="6" class="text-center py-4">' +
                    '<i class="bi bi-funnel text-muted me-2"></i>' +
                    '<span class="text-muted">No customers match your search or filters.</span>' +
                    '</td></tr>'
                );
            }
        } else {
            if ($noResultRow.length) { $noResultRow.remove(); }
            if ($emptyRow.length) { $emptyRow.show(); }
        }
    }

    function resetCustomerFilters() {
        $('#searchCustomer').val('');
        $('#filterAvailability').val('');
        if ($('#filterSiteCode').length) { $('#filterSiteCode').val(''); }
        applyCustomerFilters();
    }

    /* =========================================================
       SAFE INIT — jQuery may be loaded in layout/footer AFTER
       this inline script runs. If $ is undefined at parse time,
       the top-level $(function(){...}) throws and the filter
       handlers never bind (classic "filters don't work" symptom
       while Add/Edit/Delete still work, because those fire on
       user interaction, by which time jQuery has loaded).
       Wait for jQuery, then bind on DOM-ready.
       ========================================================= */
    function initCustomerFilters() {
        // Initial count + row visibility
        applyCustomerFilters();

        // Live events (off + on guards against any double-binding)
        $('#searchCustomer').off('keyup input').on('keyup input', applyCustomerFilters);
        $('#filterAvailability').off('change').on('change', applyCustomerFilters);
        $('#filterSiteCode').off('change').on('change', applyCustomerFilters);
        $('#btnResetFilters').off('click').on('click', resetCustomerFilters);
    }

    (function waitForJQuery() {
        if (typeof window.jQuery === 'undefined') {
            setTimeout(waitForJQuery, 30);
            return;
        }
        // jQuery is available — run init on DOM-ready (fires
        // immediately if the DOM is already ready).
        jQuery(function () { initCustomerFilters(); });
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