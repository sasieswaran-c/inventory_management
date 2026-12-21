<?php
$is_superadmin = (isset($user_role) && $user_role === 'Superadmin');
?>
<!-- ============ PAGE HEADER ============ -->
<div class="customer-header mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center">
        <div>
            <h2 class="fw-bold text-dark mb-1"><i class="bi bi-receipt me-2 text-primary"></i>Order Management</h2>
            <p class="text-muted mb-0">Manage orders with multiple line items.</p>
        </div>
        <button type="button" class="btn btn-sm" data-bs-toggle="modal"
            style="background: linear-gradient(180deg, #08275a 0%); color: white;" data-bs-target="#addOrderModal">
            <i class="bi bi-plus-lg me-2"></i>Add Order
        </button>
    </div>
</div>

<!-- ============ SEARCH + FILTERS ============ -->
<div class="card bg-white shadow-sm border-0 mb-4">
    <div class="card-body p-3">
        <div class="row g-2 align-items-center">
            <div class="col-lg-4 col-md-12">
                <div class="d-flex align-items-center bg-light rounded px-3 py-2">
                    <i class="bi bi-search text-muted me-2"></i>
                    <input type="text" id="searchOrder"
                        class="form-control form-control-sm border-0 bg-transparent ps-0"
                        placeholder="Search by order no, customer...">
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <select id="filterStatus" class="form-select form-select-sm">
                    <option value="">All Status</option>
                    <option value="Pending">Pending</option>
                    <option value="Confirmed">Confirmed</option>
                    <option value="Shipped">Shipped</option>
                    <option value="Delivered">Delivered</option>
                    <option value="Cancelled">Cancelled</option>
                </select>
            </div>
            <div class="col-lg-3 col-md-6">
                <select id="filterCustomer" class="form-select form-select-sm">
                    <option value="">All Customers</option>
                    <?php if (!empty($customers)): ?>
                        <?php foreach ($customers as $c): ?>
                            <option value="<?php echo (int) $c->customer_id; ?>">
                                <?php echo htmlspecialchars($c->customer_name); ?></option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>
            <div class="col-lg-2 col-md-12 text-lg-end text-center">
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
        <span class="text-dark fw-semibold"><i class="bi bi-table me-2 text-muted"></i>Order Records</span>
        <span class="badge bg-primary text-white" id="orderTableCount">0</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="orderTable">
                <thead class="table-light">
                    <tr>
                        <th class="fw-semibold text-dark">Order #</th>
                        <th class="fw-semibold text-dark">Customer</th>
                        <th class="fw-semibold text-dark">Items</th>
                        <th class="fw-semibold text-dark">Total</th>
                        <th class="fw-semibold text-dark">Status</th>
                        <?php if ($is_superadmin): ?>
                            <th class="fw-semibold text-dark">Site Code</th><?php endif; ?>
                        <th class="fw-semibold text-dark text-end">Actions</th>
                    </tr>
                </thead>
                <tbody id="orderTableBody">
                    <?php if (!empty($orders)): ?>
                        <?php foreach ($orders as $o): ?>
                            <?php
                            $item_count = isset($o->items) ? count($o->items) : 0;
                            $first_product = ($item_count > 0 && !empty($o->items[0]->product_name)) ? $o->items[0]->product_name : 'N/A';
                            $attr_search = strtolower(trim($o->order_number . ' ' . ($o->customer_name ?? '') . ' ' . ($o->customer_number ?? '') . ' ' . ($o->site_code ?? '')));
                            $status_color = 'secondary';
                            switch ($o->order_status) {
                                case 'Pending':
                                    $status_color = 'warning';
                                    break;
                                case 'Confirmed':
                                    $status_color = 'info';
                                    break;
                                case 'Shipped':
                                    $status_color = 'primary';
                                    break;
                                case 'Delivered':
                                    $status_color = 'success';
                                    break;
                                case 'Cancelled':
                                    $status_color = 'danger';
                                    break;
                            }
                            ?>
                            <tr class="order-row" data-customer-id="<?php echo (int) $o->customer_id; ?>"
                                data-status="<?php echo htmlspecialchars($o->order_status); ?>"
                                data-site-code="<?php echo htmlspecialchars($o->site_code ?? ''); ?>"
                                data-search="<?php echo htmlspecialchars($attr_search); ?>">
                                <td><span class="fw-medium text-dark"><?php echo htmlspecialchars($o->order_number); ?></span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <span
                                            class="avatar-circle me-2"><?php echo strtoupper(substr($o->customer_name ?? 'N', 0, 1)); ?></span>
                                        <span
                                            class="fw-medium text-dark"><?php echo htmlspecialchars($o->customer_name ?? 'N/A'); ?></span>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border fw-medium">
                                        <i class="bi bi-box-seam me-1 text-muted"></i><?php echo $item_count; ?>
                                        item<?php echo $item_count !== 1 ? 's' : ''; ?>
                                    </span>
                                    <?php if ($item_count > 0): ?>
                                        <div class="small text-muted mt-1">
                                            <?php echo htmlspecialchars($first_product); ?>            <?php echo $item_count > 1 ? ' + ' . ($item_count - 1) . ' more' : ''; ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td><span class="fw-bold text-dark">₹
                                        <?php echo number_format((float) $o->order_total, 2); ?></span></td>
                                <td><span
                                        class="badge bg-<?php echo $status_color; ?> badge-availability"><?php echo htmlspecialchars($o->order_status); ?></span>
                                </td>
                                <?php if ($is_superadmin): ?>
                                    <td>
                                        <span class="badge bg-light text-dark border fw-medium">
                                            <i
                                                class="bi bi-geo-alt me-1 text-muted"></i><?php echo htmlspecialchars($o->site_code ?? 'N/A'); ?>
                                        </span>
                                    </td>
                                <?php endif; ?>
                                <td class="text-end">
                                    <button type="button" class="btn btn-outline-primary btn-sm btn-action me-1"
                                        onclick="openViewOrderModal(<?php echo (int) $o->order_id; ?>)" title="View"><i
                                            class="bi bi-eye"></i></button>
                                    <button type="button" class="btn btn-outline-warning btn-sm btn-action me-1"
                                        onclick="openEditOrderModal(<?php echo (int) $o->order_id; ?>)" title="Edit"><i
                                            class="bi bi-pencil-square"></i></button>
                                    <button type="button" class="btn btn-outline-danger btn-sm btn-action"
                                        onclick="openDeleteOrderModal(<?php echo (int) $o->order_id; ?>)" title="Delete"><i
                                            class="bi bi-trash3"></i></button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr class="empty-row">
                            <td colspan="<?php echo $is_superadmin ? 7 : 6; ?>" class="text-center py-5">
                                <div class="empty-state">
                                    <i class="bi bi-inbox fs-1 text-muted mb-3"></i>
                                    <h5 class="text-muted fw-medium">No orders found</h5>
                                    <p class="text-muted small">Get started by adding your first order.</p>
                                    <button type="button" class="btn btn-primary mt-3" data-bs-toggle="modal"
                                        data-bs-target="#addOrderModal">
                                        <i class="bi bi-plus-lg me-2"></i>Add Order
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

<!-- ============ ADD ORDER MODAL (Compact + / − Row UI) ============ -->
<div class="modal fade" id="addOrderModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-gradient-to-r from-primary to-indigo text-white border-0 pb-3">
                <h5 class="modal-title fw-bold"><i class="bi bi-receipt me-2"></i>Add Order</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form id="addOrderForm" method="post" action="<?php echo base_url('order/add'); ?>" autocomplete="off"
                onsubmit="return submitAddOrder(event)">
                <div class="modal-body p-4">

                    <div class="row g-3 mb-3">
                        <?php if ($is_superadmin): ?>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold text-dark">Site Code <span
                                        class="text-danger">*</span></label>
                                <select class="form-select form-control-lg" name="site_code" id="add_site_code" required>
                                    <option value="">Select Site Code</option>
                                    <?php if (!empty($site_codes_for_dropdown)): ?>
                                        <?php foreach ($site_codes_for_dropdown as $sc): ?>
                                            <?php $sc_value = is_array($sc) ? ($sc['site_code'] ?? '') : ($sc->site_code ?? ''); ?>
                                            <option value="<?php echo htmlspecialchars($sc_value); ?>">
                                                <?php echo htmlspecialchars($sc_value); ?></option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                        <?php endif; ?>
                        <div class="<?php echo $is_superadmin ? 'col-md-3' : 'col-md-6'; ?>">
                            <label class="form-label fw-semibold text-dark">Customer <span
                                    class="text-danger">*</span></label>
                            <select class="form-select form-control-lg" name="customer_id" id="add_customer_id"
                                required>
                                <option value="">Select Customer</option>
                                <?php if (!empty($customers)): ?>
                                    <?php foreach ($customers as $c): ?>
                                        <option value="<?php echo (int) $c->customer_id; ?>">
                                            <?php echo htmlspecialchars($c->customer_name . ' (' . $c->customer_number . ')'); ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="<?php echo $is_superadmin ? 'col-md-3' : 'col-md-6'; ?>">
                            <label class="form-label fw-semibold text-dark">Order Status <span
                                    class="text-danger">*</span></label>
                            <select class="form-select form-control-lg" name="order_status" required>
                                <option value="Pending">Pending</option>
                                <option value="Confirmed">Confirmed</option>
                                <option value="Shipped">Shipped</option>
                                <option value="Delivered">Delivered</option>
                                <option value="Cancelled">Cancelled</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold text-dark">Order Number <span
                                    class="text-muted small">(optional)</span></label>
                            <input type="text" class="form-control form-control-lg" name="order_number" maxlength="50"
                                placeholder="Leave blank to auto">
                        </div>
                    </div>

                    <div class="product-rows-header">
                        <div class="row g-2 align-items-center fw-semibold text-dark small text-uppercase">
                            <div class="col-md-5">Product</div>
                            <div class="col-md-2">Qty</div>
                            <div class="col-md-2">Unit Price</div>
                            <div class="col-md-2">Line Total</div>
                            <div class="col-md-1 text-center">Action</div>
                        </div>
                    </div>

                    <div id="addOrderItems"></div>

                    <div class="mt-2 text-center">
                        <button type="button" class="btn btn-outline-primary btn-sm px-3"
                            onclick="addOrderItemRow('add')">
                            <i class="bi bi-plus-lg me-1"></i>Add Another Item
                        </button>
                    </div>

                    <div class="row g-3 mt-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Order Total</label>
                            <input type="text" class="form-control form-control-lg bg-light fw-bold"
                                id="add_order_total" readonly value="₹ 0.00">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Notes</label>
                            <textarea class="form-control form-control-lg" name="order_notes" maxlength="255" rows="2"
                                placeholder="Optional notes"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 bg-light d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-outline-secondary btn-lg px-4"
                        data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-lg px-4">
                        <i class="bi bi-check-lg me-2"></i>Save
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============ EDIT ORDER MODAL (Compact + / − Row UI) ============ -->
<div class="modal fade" id="editOrderModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-gradient-to-r from-warning to-orange text-white border-0 pb-3">
                <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Edit Order</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form id="editOrderForm" method="post" action="#" autocomplete="off"
                onsubmit="return submitEditOrder(event)">
                <div class="modal-body p-4">
                    <input type="hidden" name="order_id" id="edit_order_id">

                    <div class="row g-3 mb-3">
                        <?php if ($is_superadmin): ?>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold text-dark">Site Code <span
                                        class="text-danger">*</span></label>
                                <select class="form-select form-control-lg" name="site_code" id="edit_site_code" required>
                                    <option value="">Select Site Code</option>
                                    <?php if (!empty($site_codes_for_dropdown)): ?>
                                        <?php foreach ($site_codes_for_dropdown as $sc): ?>
                                            <?php $sc_value = is_array($sc) ? ($sc['site_code'] ?? '') : ($sc->site_code ?? ''); ?>
                                            <option value="<?php echo htmlspecialchars($sc_value); ?>">
                                                <?php echo htmlspecialchars($sc_value); ?></option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                        <?php endif; ?>
                        <div class="<?php echo $is_superadmin ? 'col-md-3' : 'col-md-6'; ?>">
                            <label class="form-label fw-semibold text-dark">Customer <span
                                    class="text-danger">*</span></label>
                            <select class="form-select form-control-lg" name="customer_id" id="edit_customer_id"
                                required>
                                <option value="">Select Customer</option>
                                <?php if (!empty($customers)): ?>
                                    <?php foreach ($customers as $c): ?>
                                        <option value="<?php echo (int) $c->customer_id; ?>">
                                            <?php echo htmlspecialchars($c->customer_name . ' (' . $c->customer_number . ')'); ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="<?php echo $is_superadmin ? 'col-md-3' : 'col-md-6'; ?>">
                            <label class="form-label fw-semibold text-dark">Order Status <span
                                    class="text-danger">*</span></label>
                            <select class="form-select form-control-lg" name="order_status" id="edit_order_status"
                                required>
                                <option value="Pending">Pending</option>
                                <option value="Confirmed">Confirmed</option>
                                <option value="Shipped">Shipped</option>
                                <option value="Delivered">Delivered</option>
                                <option value="Cancelled">Cancelled</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold text-dark">Order Number <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-lg" name="order_number"
                                id="edit_order_number" maxlength="50" required>
                        </div>
                    </div>

                    <div class="product-rows-header">
                        <div class="row g-2 align-items-center fw-semibold text-dark small text-uppercase">
                            <div class="col-md-5">Product</div>
                            <div class="col-md-2">Qty</div>
                            <div class="col-md-2">Unit Price</div>
                            <div class="col-md-2">Line Total</div>
                            <div class="col-md-1 text-center">Action</div>
                        </div>
                    </div>

                    <div id="editOrderItems"></div>

                    <div class="mt-2 text-center">
                        <button type="button" class="btn btn-outline-primary btn-sm px-3"
                            onclick="addOrderItemRow('edit')">
                            <i class="bi bi-plus-lg me-1"></i>Add Another Item
                        </button>
                    </div>

                    <div class="row g-3 mt-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Order Total</label>
                            <input type="text" class="form-control form-control-lg bg-light fw-bold"
                                id="edit_order_total" readonly value="₹ 0.00">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Notes</label>
                            <textarea class="form-control form-control-lg" name="order_notes" id="edit_order_notes"
                                maxlength="255" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 bg-light d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-outline-secondary btn-lg px-4"
                        data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning btn-lg px-4">
                        <i class="bi bi-check-lg me-2"></i>Save
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============ VIEW ORDER MODAL ============ -->
<div class="modal fade" id="viewOrderModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-gradient-to-r from-success to-green text-white border-0 pb-3">
                <h5 class="modal-title fw-bold"><i class="bi bi-info-circle me-2"></i>Order Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="detail-card p-3 bg-light rounded-3 border-0"><label
                                class="form-label fw-semibold text-muted small text-uppercase">Order Number</label>
                            <p class="fw-bold text-dark mb-0" id="view_order_number"></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="detail-card p-3 bg-light rounded-3 border-0"><label
                                class="form-label fw-semibold text-muted small text-uppercase">Status</label>
                            <p class="fw-bold text-dark mb-0" id="view_order_status"></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="detail-card p-3 bg-light rounded-3 border-0"><label
                                class="form-label fw-semibold text-muted small text-uppercase">Customer</label>
                            <p class="fw-bold text-dark mb-0" id="view_customer_name"></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="detail-card p-3 bg-light rounded-3 border-0"><label
                                class="form-label fw-semibold text-muted small text-uppercase">Total</label>
                            <p class="fw-bold text-dark mb-0" id="view_order_total"></p>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="detail-card p-3 bg-light rounded-3 border-0"><label
                                class="form-label fw-semibold text-muted small text-uppercase">Notes</label>
                            <p class="fw-bold text-dark mb-0" id="view_order_notes"></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="detail-card p-3 bg-light rounded-3 border-0"><label
                                class="form-label fw-semibold text-muted small text-uppercase">Created</label>
                            <p class="fw-bold text-dark mb-0" id="view_order_created"></p>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <h6 class="fw-bold text-dark mb-2"><i class="bi bi-list-ul me-1"></i>Order Items</h6>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Product</th>
                                    <th class="text-end">Qty</th>
                                    <th class="text-end">Unit Price</th>
                                    <th class="text-end">Total</th>
                                </tr>
                            </thead>
                            <tbody id="view_order_items_body">
                                <tr>
                                    <td colspan="4" class="text-center text-muted">No items.</td>
                                </tr>
                            </tbody>
                        </table>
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

<!-- ============ CONFIRM DELETE ORDER MODAL ============ -->
<div class="modal fade" id="confirmDeleteOrderModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-body text-center p-4">
                <div class="bg-danger bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                    style="width: 80px; height: 80px;">
                    <i class="bi bi-exclamation-triangle-fill text-danger fs-1"></i>
                </div>
                <h5 class="fw-bold text-dark mb-2">Confirm Delete</h5>
                <p class="text-muted mb-4">Are you sure you want to delete this order? This action cannot be undone.</p>
                <div class="d-flex gap-2 justify-content-center">
                    <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger px-4" id="btnConfirmDeleteOrder"
                        onclick="confirmDeleteOrderNow()">Delete</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ============ MESSAGE MODAL ============ -->
<div class="modal fade" id="orderMessageModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header pb-3" id="orderMessageModalHeader">
                <h5 class="modal-title fw-bold" id="orderMessageModalTitle">Message</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <p class="mb-0" id="orderMessageModalBody"></p>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-primary px-4" id="orderMessageModalOkBtn"
                    data-bs-dismiss="modal">OK</button></div>
        </div>
    </div>
</div>

<script>
    var ORDER_BASE_URL = '<?php echo rtrim(base_url(), "/") . "/"; ?>';
    var ORDER_USER_ROLE = '<?php echo isset($user_role) ? $user_role : ""; ?>';

    var ORDER_PRODUCTS = <?php
    $pl = array();
    if (!empty($products)) {
        foreach ($products as $p) {
            $pl[] = array('id' => (int) $p->product_id, 'name' => $p->product_name, 'price' => (float) $p->product_price);
        }
    }
    echo json_encode($pl);
    ?>;

    function escapeAttr(s) {
        return String(s).replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    }

    function showOrderBootstrapModal(id) {
        var el = document.getElementById(id); if (!el) return;
        if (typeof bootstrap === 'undefined' || !bootstrap.Modal) return;
        try { bootstrap.Modal.getOrCreateInstance(el).show(); } catch (e) { console.error(e); }
    }
    function hideOrderBootstrapModal(id) {
        var el = document.getElementById(id); if (!el) return;
        if (typeof bootstrap === 'undefined' || !bootstrap.Modal) return;
        try { var i = bootstrap.Modal.getInstance(el); if (i) i.hide(); } catch (e) { console.error(e); }
    }

    var _orderMessageRedirectUrl = null;
    window.showOrderMessage = function (type, title, message, redirectUrl) {
        _orderMessageRedirectUrl = redirectUrl || null;
        var header = document.getElementById('orderMessageModalHeader');
        var ttlEl = document.getElementById('orderMessageModalTitle');
        var bodyEl = document.getElementById('orderMessageModalBody');
        var okBtn = document.getElementById('orderMessageModalOkBtn');
        header.className = 'modal-header pb-3';
        if (type === 'success') { header.classList.add('bg-success', 'text-white'); ttlEl.innerHTML = '<i class="bi bi-check-circle-fill me-2"></i>' + (title || 'Success'); okBtn.className = 'btn btn-success px-4'; }
        else if (type === 'error') { header.classList.add('bg-danger', 'text-white'); ttlEl.innerHTML = '<i class="bi bi-exclamation-triangle-fill me-2"></i>' + (title || 'Error'); okBtn.className = 'btn btn-danger px-4'; }
        else if (type === 'warning') { header.classList.add('bg-warning', 'text-dark'); ttlEl.innerHTML = '<i class="bi bi-exclamation-circle-fill me-2"></i>' + (title || 'Warning'); okBtn.className = 'btn btn-warning px-4'; }
        else { header.classList.add('bg-primary', 'text-white'); ttlEl.innerHTML = '<i class="bi bi-info-circle-fill me-2"></i>' + (title || 'Message'); okBtn.className = 'btn btn-primary px-4'; }
        bodyEl.innerHTML = message || '';
        showOrderBootstrapModal('orderMessageModal');
    };

    document.addEventListener('DOMContentLoaded', function () {
        var m = document.getElementById('orderMessageModal');
        if (!m) return;
        m.addEventListener('hidden.bs.modal', function () {
            if (_orderMessageRedirectUrl) { var url = _orderMessageRedirectUrl; _orderMessageRedirectUrl = null; window.location.replace(url); }
        });
    });

    /* ---------- LINE ITEM ROW BUILDER ---------- */

    function buildProductOptions(selectedId) {
        var html = '<option value="">Select Product</option>';
        for (var i = 0; i < ORDER_PRODUCTS.length; i++) {
            var p = ORDER_PRODUCTS[i];
            html += '<option value="' + p.id + '"' + (String(selectedId) === String(p.id) ? ' selected' : '') +
                ' data-price="' + p.price + '">' + escapeAttr(p.name) + '</option>';
        }
        return html;
    }

    /**
     * Adds a new line item row.
     * mode = 'add' | 'edit'
     * itemId  — existing item_id (only for edit; blank for new rows)
     */
    function addOrderItemRow(mode, productId, qty, price, itemId) {
        var containerId = (mode === 'add') ? 'addOrderItems' : 'editOrderItems';
        var container = document.getElementById(containerId);
        if (!container) return;

        var row = document.createElement('div');
        row.className = 'row g-2 order-item-row align-items-center mb-2';
        row.setAttribute('data-item-id', itemId || '');

        var qtyVal = (qty !== undefined && qty !== null) ? qty : '';
        var priceVal = (price !== undefined && price !== null) ? Number(price).toFixed(2) : '';

        row.innerHTML =
            '<input type="hidden" name="item_id[]" value="' + escapeAttr(itemId || '') + '">' +
            '<div class="col-md-5">' +
            '<select class="form-select form-control-lg product-id-input" name="product_id[]">' + buildProductOptions(productId) + '</select>' +
            '</div>' +
            '<div class="col-md-2">' +
            '<input type="number" class="form-control form-control-lg qty-input" name="item_quantity[]" min="1" step="1" placeholder="1" value="' + qtyVal + '">' +
            '</div>' +
            '<div class="col-md-2">' +
            '<input type="number" class="form-control form-control-lg price-input" name="item_unit_price[]" min="0" step="0.01" placeholder="0.00" value="' + priceVal + '">' +
            '</div>' +
            '<div class="col-md-2">' +
            '<input type="text" class="form-control form-control-lg row-total-input bg-light" readonly value="₹ 0.00">' +
            '</div>' +
            '<div class="col-md-1 d-flex align-items-center justify-content-center gap-1">' +
            '<button type="button" class="btn btn-sm btn-outline-primary p-btn-plus" onclick="addOrderItemRow(\'' + mode + '\')" title="Add Row"><i class="bi bi-plus-lg"></i></button>' +
            '<button type="button" class="btn btn-sm btn-outline-danger p-btn-minus" onclick="removeOrderItemRow(this)" title="Remove Row"><i class="bi bi-dash-lg"></i></button>' +
            '</div>';

        container.appendChild(row);

        var $row = $(row);
        $row.find('.product-id-input').on('change', function () {
            var $opt = $(this).find('option:selected');
            var price = parseFloat($opt.attr('data-price') || 0) || 0;
            var $price = $row.find('.price-input');
            if (price > 0 && (!$price.val() || parseFloat($price.val()) === 0)) {
                $price.val(price.toFixed(2));
            }
            recalcRowTotal($row);
            recalcOrderTotal(mode);
        });
        $row.find('.qty-input, .price-input').on('input', function () {
            recalcRowTotal($row);
            recalcOrderTotal(mode);
        });

        recalcRowTotal($row);
        recalcOrderTotal(mode);
    }

    function recalcRowTotal($row) {
        var q = parseFloat($row.find('.qty-input').val() || 0) || 0;
        var p = parseFloat($row.find('.price-input').val() || 0) || 0;
        $row.find('.row-total-input').val('₹ ' + (q * p).toFixed(2));
    }

    function recalcOrderTotal(mode) {
        var containerId = (mode === 'add') ? 'addOrderItems' : 'editOrderItems';
        var totalSel = (mode === 'add') ? '#add_order_total' : '#edit_order_total';
        var sum = 0;
        $('#' + containerId + ' .order-item-row').each(function () {
            var q = parseFloat($(this).find('.qty-input').val() || 0) || 0;
            var p = parseFloat($(this).find('.price-input').val() || 0) || 0;
            sum += q * p;
        });
        $(totalSel).val('₹ ' + sum.toFixed(2));
    }

    function removeOrderItemRow(btn) {
        var row = btn.closest('.order-item-row');
        if (!row) return;
        var container = row.parentNode;
        var mode = container.id === 'addOrderItems' ? 'add' : 'edit';
        if (container.querySelectorAll('.order-item-row').length <= 1) {
            showOrderMessage('warning', 'Cannot Remove', 'At least one product line item is required.');
            return;
        }
        row.remove();
        recalcOrderTotal(mode);
    }

    /* ---------- VIEW ---------- */
    function openViewOrderModal(id) {
        if (!id) return;
        $.ajax({ url: ORDER_BASE_URL + 'order/view/' + id, type: 'GET', dataType: 'json', cache: false })
            .done(function (res) {
                if (res && res.status === 'success' && res.data) {
                    var d = res.data;
                    $('#view_order_number').text(d.order_number || '');
                    $('#view_order_status').text(d.order_status || '');
                    $('#view_customer_name').text(d.customer_name || 'N/A');
                    $('#view_order_total').text('₹ ' + parseFloat(d.order_total || 0).toFixed(2));
                    $('#view_order_notes').text(d.order_notes || '—');
                    $('#view_order_created').text(d.order_created || '');

                    var $tbody = $('#view_order_items_body');
                    $tbody.empty();
                    if (d.items && d.items.length) {
                        d.items.forEach(function (it) {
                            $tbody.append(
                                '<tr>' +
                                '<td>' + escapeAttr(it.product_name || 'N/A') + '</td>' +
                                '<td class="text-end">' + (it.item_quantity || 0) + '</td>' +
                                '<td class="text-end">₹ ' + parseFloat(it.item_unit_price || 0).toFixed(2) + '</td>' +
                                '<td class="text-end fw-bold">₹ ' + parseFloat(it.item_total || 0).toFixed(2) + '</td>' +
                                '</tr>'
                            );
                        });
                    } else {
                        $tbody.append('<tr><td colspan="4" class="text-center text-muted">No items.</td></tr>');
                    }
                    showOrderBootstrapModal('viewOrderModal');
                } else {
                    showOrderMessage('error', 'Error', (res && res.message) ? res.message : 'Unable to fetch details');
                }
            }).fail(function (xhr) {
                showOrderMessage('error', 'Error', 'Server error ' + xhr.status + ' while fetching order.');
            });
    }

    /* ---------- EDIT ---------- */
    function openEditOrderModal(id) {
        if (!id) return;
        $.ajax({ url: ORDER_BASE_URL + 'order/view/' + id, type: 'GET', dataType: 'json', cache: false })
            .done(function (res) {
                if (res && res.status === 'success' && res.data) {
                    var d = res.data;
                    $('#edit_order_id').val(d.order_id);
                    $('#edit_order_number').val(d.order_number);
                    $('#edit_order_status').val(d.order_status);
                    $('#edit_customer_id').val(String(d.customer_id));
                    $('#edit_order_notes').val(d.order_notes || '');
                    if ($('#edit_site_code').length) {
                        var cur = d.site_code || '';
                        if (cur && !$('#edit_site_code').find('option[value="' + cur + '"]').length) {
                            $('#edit_site_code').append('<option value="' + cur + '">' + cur + ' (current)</option>');
                        }
                        $('#edit_site_code').val(cur);
                    }

                    // Rebuild item rows (with item_id preserved)
                    var $container = $('#editOrderItems');
                    $container.empty();
                    if (d.items && d.items.length) {
                        d.items.forEach(function (it) {
                            addOrderItemRow('edit', it.product_id, it.item_quantity, it.item_unit_price, it.item_id);
                        });
                    } else {
                        addOrderItemRow('edit');
                    }
                    showOrderBootstrapModal('editOrderModal');
                } else {
                    showOrderMessage('error', 'Error', (res && res.message) ? res.message : 'Unable to fetch details');
                }
            }).fail(function (xhr) {
                showOrderMessage('error', 'Error', 'Server error ' + xhr.status + ' while loading order.');
            });
    }

    /* ---------- DELETE ---------- */
    var _orderDeleteId = null;
    function openDeleteOrderModal(id) { if (!id) return; _orderDeleteId = id; showOrderBootstrapModal('confirmDeleteOrderModal'); }
    function confirmDeleteOrderNow() {
        if (!_orderDeleteId) return;
        var id = _orderDeleteId;
        try { hideOrderBootstrapModal('confirmDeleteOrderModal'); } catch (e) { }
        $.ajax({ url: ORDER_BASE_URL + 'order/delete/' + encodeURIComponent(id), type: 'POST', dataType: 'json', cache: false })
            .done(function (res) {
                if (res && res.status === 'success') {
                    _orderDeleteId = null;
                    showOrderMessage('success', 'Deleted', res.message || 'Order deleted successfully.', ORDER_BASE_URL + 'order');
                } else {
                    showOrderMessage('error', 'Delete Failed', (res && res.message) ? res.message : 'Failed to delete order.');
                }
            }).fail(function (xhr) {
                showOrderMessage('error', 'Error', 'Server error ' + xhr.status + ' while deleting order.');
            });
    }

    /* ---------- ADD ---------- */
    function submitAddOrder(e) {
        if (e) e.preventDefault();
        if (ORDER_USER_ROLE === 'Superadmin' && !$('#add_site_code').val()) {
            showOrderMessage('error', 'Error', 'Please select a Site Code.'); return false;
        }
        var valid = 0;
        $('#addOrderItems .order-item-row').each(function () {
            var pid = $(this).find('.product-id-input').val();
            var q = $(this).find('.qty-input').val();
            var p = $(this).find('.price-input').val();
            if (pid && parseFloat(q) > 0 && p !== '') valid++;
        });
        if (valid === 0) { showOrderMessage('error', 'Error', 'Please add at least one valid product item.'); return false; }

        $.ajax({ url: ORDER_BASE_URL + 'order/add', type: 'POST', data: $('#addOrderForm').serialize(), dataType: 'json', cache: false })
            .done(function (res) {
                if (res && res.status === 'success') {
                    hideOrderBootstrapModal('addOrderModal');
                    showOrderMessage('success', 'Success', res.message, ORDER_BASE_URL + 'order');
                } else {
                    showOrderMessage('error', 'Error', (res && res.message) ? res.message : 'Failed to add order');
                }
            }).fail(function (xhr) {
                showOrderMessage('error', 'Error', 'Server error ' + xhr.status + ' while adding order.');
            });
        return false;
    }

    /* ---------- EDIT SUBMIT ---------- */
    function submitEditOrder(e) {
        if (e) e.preventDefault();
        var id = $('#edit_order_id').val();
        if (!id) { showOrderMessage('error', 'Error', 'Missing order ID'); return false; }
        if (ORDER_USER_ROLE === 'Superadmin' && !$('#edit_site_code').val()) {
            showOrderMessage('error', 'Error', 'Please select a Site Code.'); return false;
        }
        var valid = 0;
        $('#editOrderItems .order-item-row').each(function () {
            var pid = $(this).find('.product-id-input').val();
            var q = $(this).find('.qty-input').val();
            var p = $(this).find('.price-input').val();
            if (pid && parseFloat(q) > 0 && p !== '') valid++;
        });
        if (valid === 0) { showOrderMessage('error', 'Error', 'Please add at least one valid product item.'); return false; }

        $.ajax({ url: ORDER_BASE_URL + 'order/edit/' + encodeURIComponent(id), type: 'POST', data: $('#editOrderForm').serialize(), dataType: 'json', cache: false })
            .done(function (res) {
                if (res && res.status === 'success') {
                    hideOrderBootstrapModal('editOrderModal');
                    showOrderMessage('success', 'Success', res.message, ORDER_BASE_URL + 'order');
                } else {
                    showOrderMessage('error', 'Error', (res && res.message) ? res.message : 'Failed to update order');
                }
            }).fail(function (xhr) {
                showOrderMessage('error', 'Error', 'Server error ' + xhr.status + ' while updating order.');
            });
        return false;
    }

    /* ---------- SEARCH + FILTER ---------- */
    function applyOrderFilters() {
        var search = (($('#searchOrder').val() || '').toString()).toLowerCase().trim();
        var status = ($('#filterStatus').val() || '').toString().trim();
        var customerId = ($('#filterCustomer').val() || '').toString().trim();
        var siteCode = ($('#filterSiteCode').length ? ($('#filterSiteCode').val() || '') : '').toString().trim();

        var visibleCount = 0;
        $('#orderTableBody tr.order-row').each(function () {
            var $row = $(this);
            var rowSearch = ($row.attr('data-search') || '').toLowerCase();
            var rowStatus = ($row.attr('data-status') || '').toString();
            var rowCust = ($row.attr('data-customer-id') || '').toString();
            var rowSite = ($row.attr('data-site-code') || '').toString();

            var matchSearch = !search || rowSearch.indexOf(search) > -1;
            var matchStatus = !status || rowStatus === status;
            var matchCust = !customerId || rowCust === customerId;
            var matchSite = !siteCode || rowSite === siteCode;

            var show = matchSearch && matchStatus && matchCust && matchSite;
            $row.toggle(show);
            if (show) visibleCount++;
        });
        $('#orderTableCount').text(visibleCount + ' record' + (visibleCount !== 1 ? 's' : ''));

        var $emptyRow = $('#orderTableBody tr.empty-row');
        var $noResultRow = $('#orderTableBody tr.no-result-row');
        var colspan = $('#orderTable thead tr th').length;
        if (visibleCount === 0) {
            if ($emptyRow.length) $emptyRow.hide();
            if (!$noResultRow.length) {
                $('#orderTableBody').append(
                    '<tr class="no-result-row"><td colspan="' + colspan + '" class="text-center py-4">' +
                    '<i class="bi bi-funnel text-muted me-2"></i>' +
                    '<span class="text-muted">No orders match your search or filters.</span>' +
                    '</td></tr>'
                );
            }
        } else {
            if ($noResultRow.length) $noResultRow.remove();
            if ($emptyRow.length) $emptyRow.show();
        }
    }

    function resetOrderFilters() {
        $('#searchOrder').val('');
        $('#filterStatus').val('');
        $('#filterCustomer').val('');
        if ($('#filterSiteCode').length) $('#filterSiteCode').val('');
        applyOrderFilters();
    }

    function initOrderFilters() {
        applyOrderFilters();
        $('#searchOrder').off('keyup input').on('keyup input', applyOrderFilters);
        $('#filterStatus').off('change').on('change', applyOrderFilters);
        $('#filterCustomer').off('change').on('change', applyOrderFilters);
        $('#filterSiteCode').off('change').on('change', applyOrderFilters);
        $('#btnResetFilters').off('click').on('click', resetOrderFilters);
    }

    (function initAddRowsOnOpen() {
        document.addEventListener('DOMContentLoaded', function () {
            var addModal = document.getElementById('addOrderModal');
            if (!addModal) return;
            addModal.addEventListener('shown.bs.modal', function () {
                var container = document.getElementById('addOrderItems');
                if (container.querySelectorAll('.order-item-row').length === 0) {
                    addOrderItemRow('add');
                }
            });
        });
    })();

    (function waitForJQuery() {
        if (typeof window.jQuery === 'undefined') { setTimeout(waitForJQuery, 30); return; }
        jQuery(function () { initOrderFilters(); });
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

    .modal-xl {
        max-width: 1100px;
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

        .modal-lg,
        .modal-xl {
            max-width: 95%;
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
        --gradient-start: #0d6efd;
        --gradient-end: #6610f2;
    }

    .from-warning {
        --gradient-start: #ffc107;
        --gradient-end: #fd7e14;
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

    /* Product-style row UI (identical to Product module) */
    .product-rows-header {
        background: #e2e8f0;
        border-radius: 8px;
        padding: 0.5rem 0.75rem;
        margin-bottom: 0.5rem;
    }

    .order-item-row {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 0.5rem;
        margin: 0 !important;
        margin-bottom: 0.5rem !important;
    }

    .order-item-row .form-control-lg,
    .order-item-row .form-select-lg {
        padding: 0.45rem 0.6rem;
        font-size: 0.9rem;
    }

    .order-item-row .btn-sm {
        width: 34px;
        height: 34px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    @media (max-width: 991px) {
        .product-rows-header {
            display: none;
        }
    }
</style>