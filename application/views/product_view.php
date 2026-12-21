<?php
$is_superadmin = (isset($user_role) && $user_role === 'Superadmin');
?>
<style>
    :root {
        --pm-border: #e5e9f0;
        --pm-border-soft: #eef2f6;
        --pm-muted: #64748b;
        --pm-ink: #0f172a;
        --pm-card: #ffffff;
        --pm-band: #f8fafc;
        --pm-hover: #f1f5f9;
        --pm-accent: #2563eb;
        --pm-accent-soft: #eff6ff;
        --pm-accent-ring: rgba(37, 99, 235, .12);
        --pm-radius: 14px;
        --pm-radius-sm: 10px;
        --pm-shadow: 0 1px 2px rgba(16, 24, 40, .04), 0 4px 12px rgba(16, 24, 40, .05);
    }

    /* ---------- Page Header (Order-style gradient) ---------- */
    .pm-header {
        background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
        border: 1px solid #e9ecef;
        border-radius: 12px;
        padding: 1rem 1.5rem;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }

    .pm-header h2 {
        font-size: 1.3rem;
        letter-spacing: -.3px;
        color: var(--pm-ink);
    }

    .pm-header p {
        font-size: .85rem;
        color: var(--pm-muted);
        margin-bottom: 0;
    }

    /* ---------- Toolbar ---------- */
    .pm-toolbar {
        background: var(--pm-card);
        border: 1px solid var(--pm-border);
        border-radius: var(--pm-radius);
        padding: .75rem;
        box-shadow: var(--pm-shadow);
    }

    .pm-toolbar .form-control,
    .pm-toolbar .form-select {
        border-color: var(--pm-border);
        font-size: .86rem;
    }

    /* ---------- Main card ---------- */
    .pm-card {
        background: var(--pm-card);
        border: 1px solid var(--pm-border);
        border-radius: var(--pm-radius);
        box-shadow: var(--pm-shadow);
        overflow: hidden;
    }

    .pm-card .card-header {
        background: transparent;
        border-bottom: 1px solid var(--pm-border);
        padding: .9rem 1.1rem;
    }

    /* ---------- Table (Order-style) ---------- */
    .pm-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .pm-table thead th {
        background: #f8fafc;
        color: #475569;
        font-weight: 600;
        font-size: .74rem;
        text-transform: uppercase;
        letter-spacing: .05em;
        padding: .75rem .9rem;
        border-bottom: 1px solid var(--pm-border);
        white-space: nowrap;
    }

    .pm-table tbody td {
        padding: .8rem .9rem;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
        font-size: .9rem;
        color: var(--pm-ink);
    }

    .pm-table tbody tr:hover {
        background: var(--pm-hover);
    }

    .pm-table tbody tr:last-child td {
        border-bottom: none;
    }

    .pm-avatar {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #0d6efd, #6610f2);
        color: #fff;
        font-weight: 700;
        font-size: .85rem;
        flex-shrink: 0;
    }

    .pm-badge {
        display: inline-flex;
        align-items: center;
        gap: .25rem;
        padding: .28em .6em;
        border-radius: 999px;
        font-size: .78rem;
        font-weight: 500;
        border: 1px solid transparent;
        white-space: nowrap;
    }

    .pm-badge-muted {
        background: #f8fafc;
        color: #475569;
        border-color: var(--pm-border);
    }

    .pm-badge-info {
        background: #eff6ff;
        color: #1d4ed8;
        border-color: #bfdbfe;
    }

    .pm-price {
        font-variant-numeric: tabular-nums;
    }

    .pm-price-cost {
        color: #64748b;
    }

    .pm-price-selling {
        color: var(--pm-ink);
        font-weight: 700;
    }

    .pm-vis {
        display: inline-flex;
        gap: .35rem;
        flex-wrap: wrap;
    }

    .pm-pill {
        display: inline-flex;
        align-items: center;
        gap: .3rem;
        padding: .22em .55em;
        border-radius: 999px;
        font-size: .72rem;
        font-weight: 500;
        border: 1px solid var(--pm-border);
        background: #fff;
        color: #94a3b8;
    }

    .pm-pill.is-on {
        background: var(--pm-accent-soft);
        border-color: #bfdbfe;
        color: #1d4ed8;
    }

    .pm-pill i {
        font-size: .7rem;
    }

    /* ---------- Action buttons (Order-style outline btn-action) ---------- */
    .pm-actions {
        display: inline-flex;
        gap: .35rem;
    }

    .pm-icon-btn {
        width: 34px;
        height: 34px;
        border-radius: 9px;
        border: 1px solid var(--pm-border);
        background: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #475569;
        transition: .15s;
    }

    .pm-icon-btn:hover {
        background: rgba(13, 110, 253, 0.1);
        color: #0d6efd;
        border-color: #bfdbfe;
        transform: scale(1.1);
    }

    .pm-icon-btn.danger:hover {
        background: rgba(220, 53, 69, 0.1);
        color: #dc2626;
        border-color: #fecaca;
    }

    /* ---------- Product card in modal (kept, subtle) ---------- */
    .pm-row-card {
        position: relative;
        background: #fff;
        border: 1px solid var(--pm-border);
        border-radius: var(--pm-radius);
        margin-bottom: .85rem;
        overflow: hidden;
        box-shadow: 0 1px 2px rgba(16, 24, 40, .03);
        transition: border-color .15s, box-shadow .15s;
    }

    .pm-row-card::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 3px;
        background: linear-gradient(180deg, #0d6efd, #6610f2);
    }

    .pm-row-card:focus-within {
        border-color: #93c5fd;
        box-shadow: 0 0 0 3px var(--pm-accent-ring);
    }

    .pm-row-badge {
        position: absolute;
        top: .75rem;
        right: .9rem;
        font-size: .68rem;
        font-weight: 700;
        letter-spacing: .04em;
        text-transform: uppercase;
        background: var(--pm-accent-soft);
        color: var(--pm-accent);
        padding: .2rem .55rem;
        border-radius: 999px;
        border: 1px solid #bfdbfe;
        z-index: 1;
    }

    .pm-row-band {
        padding: .85rem 1rem .85rem 1.15rem;
    }

    .pm-row-band+.pm-row-band {
        border-top: 1px dashed var(--pm-border);
        background: linear-gradient(180deg, #fafbfd 0%, #f5f8fc 100%);
    }

    .pm-row-band .form-label {
        font-size: .7rem;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: .05em;
        margin-bottom: .3rem;
    }

    .pm-row-band .form-control,
    .pm-row-band .form-select {
        border-color: var(--pm-border);
        font-size: .9rem;
        padding: .5rem .65rem;
        border-radius: var(--pm-radius-sm);
        background: #fff;
        color: var(--pm-ink);
        transition: border-color .15s, box-shadow .15s;
    }

    .pm-row-band .form-control:focus,
    .pm-row-band .form-select:focus {
        border-color: #93c5fd;
        box-shadow: 0 0 0 3px var(--pm-accent-ring);
    }

    .pm-price-wrap {
        position: relative;
    }

    .pm-price-wrap .pm-price-symbol {
        position: absolute;
        left: .7rem;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-weight: 600;
        font-size: .9rem;
        pointer-events: none;
    }

    .pm-price-wrap .form-control {
        padding-left: 1.65rem;
    }

    /* Stepper */
    .pm-stepper {
        display: inline-flex;
        border: 1px solid var(--pm-border);
        border-radius: 999px;
        background: #fff;
        overflow: hidden;
        box-shadow: 0 1px 2px rgba(16, 24, 40, .04);
    }

    .pm-stepper button {
        width: 40px;
        height: 40px;
        border: 0;
        background: transparent;
        color: #475569;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        transition: .15s;
    }

    .pm-stepper button:hover {
        background: var(--pm-accent-soft);
        color: var(--pm-accent);
    }

    .pm-stepper button.pm-step-remove:hover {
        background: #fef2f2;
        color: #dc2626;
    }

    .pm-stepper button+button {
        border-left: 1px solid var(--pm-border);
    }

    /* Segmented visibility control */
    .pm-seg {
        display: inline-flex;
        border: 1px solid var(--pm-border);
        border-radius: var(--pm-radius-sm);
        background: #fff;
        padding: 3px;
        gap: 3px;
    }

    .pm-seg input {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .pm-seg label {
        display: inline-flex;
        align-items: center;
        gap: .32rem;
        padding: .45rem .75rem;
        font-size: .8rem;
        font-weight: 500;
        color: #64748b;
        border-radius: 8px;
        cursor: pointer;
        user-select: none;
        transition: .15s;
        white-space: nowrap;
    }

    .pm-seg label:hover {
        background: #f8fafc;
        color: #334155;
    }

    .pm-seg input:checked+label {
        background: var(--pm-accent-soft);
        color: var(--pm-accent);
        box-shadow: inset 0 0 0 1px #bfdbfe;
    }

    .pm-seg input:focus-visible+label {
        box-shadow: inset 0 0 0 1px #93c5fd, 0 0 0 3px var(--pm-accent-ring);
    }

    .pm-section-title {
        font-size: .7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .08em;
        color: #64748b;
        margin-bottom: .55rem;
        display: flex;
        align-items: center;
        gap: .5rem;
    }

    .pm-section-title::after {
        content: '';
        flex: 1;
        height: 1px;
        background: var(--pm-border);
    }

    .pm-add-another {
        width: 100%;
        border: 1.5px dashed #93c5fd;
        background: #f8fbff;
        color: var(--pm-accent);
        border-radius: var(--pm-radius-sm);
        padding: .75rem;
        font-weight: 600;
        font-size: .9rem;
        transition: .15s;
    }

    .pm-add-another:hover {
        background: var(--pm-accent-soft);
        border-color: #60a5fa;
    }

    /* ---------- Modal chrome (Order-style) ---------- */
    .pm-modal .modal-content {
        border: 0;
        border-radius: 16px;
        box-shadow: 0 20px 50px rgba(16, 24, 40, .2);
    }

    .pm-modal .modal-header {
        border-bottom: 1px solid var(--pm-border);
        padding: 1rem 1.25rem;
        border-radius: 16px 16px 0 0;
    }

    .pm-modal .modal-body {
        padding: 1.1rem 1.25rem;
        background: #fcfcfd;
    }

    .pm-modal .modal-footer {
        border-top: 1px solid var(--pm-border);
        padding: .85rem 1.25rem;
        background: #f8fafc;
        border-radius: 0 0 16px 16px;
    }

    .pm-modal .modal-title {
        font-size: 1.05rem;
        font-weight: 600;
        color: var(--pm-ink);
    }

    .pm-empty {
        text-align: center;
        padding: 3rem 1rem;
        color: var(--pm-muted);
    }

    .pm-empty i {
        font-size: 2rem;
        opacity: .5;
    }

    /* Detail cards (Order-style) */
    .detail-card {
        transition: background 0.2s ease;
    }

    .detail-card:hover {
        background: #f8f9fa !important;
    }

    /* Modal sizes (Order-style) */
    .pm-modal .modal-xl {
        max-width: 1100px;
    }

    .pm-modal .modal-lg {
        max-width: 700px;
    }

    .pm-modal .modal-sm {
        max-width: 400px;
    }

    /* Gradient modal headers (Order-style) */
    .pm-modal .modal-header.bg-gradient-to-r {
        border-radius: 16px 16px 0 0;
    }

    @media (max-width:576px) {
        .pm-stepper button {
            width: 36px;
            height: 36px;
        }

        .pm-seg label {
            padding: .4rem .6rem;
            font-size: .74rem;
        }

        .pm-row-badge {
            top: .55rem;
            right: .6rem;
        }
    }
</style>

<!-- ============ PAGE HEADER (Order-style) ============ -->
<div class="pm-header mb-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div>
        <h2 class="fw-bold text-dark mb-1"><i class="bi bi-box-seam me-2 text-primary"></i>Product Management</h2>
        <p class="text-muted mb-0">Add multiple products for a Category &amp; Subcategory with stock, colour, unit, GST,
            cost/selling price and ordering visibility.</p>
    </div>
    <button type="button" class="btn btn-sm" data-bs-toggle="modal" data-bs-target="#addProductModal"
        style="background: linear-gradient(180deg, #08275a 0%); color: white;">
        <i class="bi bi-plus-lg me-2"></i>Add Product
    </button>
</div>

<!-- ============ TOOLBAR ============ -->
<div class="pm-toolbar mb-4">
    <div class="row g-2 align-items-center">
        <div class="col-lg-4 col-md-12">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text" id="searchProduct" class="form-control border-start-0"
                    placeholder="Search product, category, colour, unit...">
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <select id="filterCategory" class="form-select form-select-sm">
                <option value="">All Categories</option>
                <?php foreach (($categories ?? []) as $c): ?>
                    <option value="<?php echo (int) $c->category_id; ?>"><?php echo htmlspecialchars($c->category_name); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-lg-2 col-md-6">
            <select id="filterColour" class="form-select form-select-sm">
                <option value="">All Colours</option>
                <?php foreach (($colours ?? []) as $co): ?>
                    <option value="<?php echo (int) $co->colour_id; ?>"><?php echo htmlspecialchars($co->colour_name); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-lg-2 col-md-6">
            <select id="filterUnit" class="form-select form-select-sm">
                <option value="">All Units</option>
                <?php foreach (($units ?? []) as $u): ?>
                    <option value="<?php echo (int) $u->unit_id; ?>"><?php echo htmlspecialchars($u->unit_name); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-lg-1 col-md-6 text-end">
            <button type="button" id="btnResetFilters" class="btn btn-outline-secondary btn-sm w-100">
                <i class="bi bi-arrow-counterclockwise"></i>
            </button>
        </div>
    </div>
</div>

<!-- ============ TABLE ============ -->
<div class="pm-card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-semibold text-dark"><i class="bi bi-table me-2 text-muted"></i>Product Records</span>
        <span class="badge bg-primary" id="productTableCount">0</span>
    </div>
    <div class="table-responsive">
        <table class="pm-table" id="productTable">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Category</th>
                    <th>Subcategory</th>
                    <th>Colour</th>
                    <th>Unit</th>
                    <th>GST</th>
                    <th class="text-end">Cost ₹</th>
                    <th class="text-end">Selling ₹</th>
                    <th class="text-end">Stock</th>
                    <th>Ordering Show</th>
                    <?php if ($is_superadmin): ?>
                        <th>Site</th><?php endif; ?>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody id="productTableBody">
                <?php if (!empty($products)): ?>
                    <?php foreach ($products as $p): ?>
                        <?php
                        $cost = (float) ($p->cost_price ?? 0);
                        $selling = (float) ($p->selling_price ?? $p->product_price ?? 0);
                        $gst = (float) ($p->gst ?? 0);
                        $sc = !empty($p->show_cost_price);
                        $ss = !empty($p->show_selling_price);
                        $search = strtolower(trim($p->product_name . ' ' . ($p->category_name ?? '') . ' ' . ($p->subcategory_name ?? '') . ' ' . ($p->colour_name ?? '') . ' ' . ($p->unit_name ?? '') . ' ' . ($p->gst ?? '') . ' ' . ($p->site_code ?? '')));
                        ?>
                        <tr class="product-row" data-category-id="<?php echo (int) $p->category_id; ?>"
                            data-colour-id="<?php echo (int) $p->colour_id; ?>" data-unit-id="<?php echo (int) $p->unit_id; ?>"
                            data-site-code="<?php echo htmlspecialchars($p->site_code ?? ''); ?>"
                            data-search="<?php echo htmlspecialchars($search); ?>">
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="pm-avatar"><?php echo strtoupper(substr($p->product_name, 0, 1)); ?></span>
                                    <span class="fw-medium"><?php echo htmlspecialchars($p->product_name); ?></span>
                                </div>
                            </td>
                            <td><span
                                    class="pm-badge pm-badge-muted"><?php echo htmlspecialchars($p->category_name ?? 'N/A'); ?></span>
                            </td>
                            <td><span
                                    class="pm-badge pm-badge-muted"><?php echo htmlspecialchars($p->subcategory_name ?? 'N/A'); ?></span>
                            </td>
                            <td><span
                                    class="pm-badge pm-badge-muted"><?php echo htmlspecialchars($p->colour_name ?? 'N/A'); ?></span>
                            </td>
                            <td><span
                                    class="pm-badge pm-badge-muted"><?php echo htmlspecialchars($p->unit_name ?? 'N/A'); ?></span>
                            </td>
                            <td>
                                <?php if ($gst > 0): ?>
                                    <span class="pm-badge pm-badge-info"><i
                                            class="bi bi-percent"></i><?php echo htmlspecialchars($p->gst); ?>%</span>
                                <?php else: ?><span class="text-muted">—</span><?php endif; ?>
                            </td>
                            <td class="text-end pm-price pm-price-cost">₹ <?php echo number_format($cost, 2); ?></td>
                            <td class="text-end pm-price pm-price-selling">₹ <?php echo number_format($selling, 2); ?></td>
                            <td class="text-end fw-medium"><?php echo (int) $p->product_quantity; ?></td>
                            <td>
                                <div class="pm-vis">
                                    <span class="pm-pill <?php echo $sc ? 'is-on' : ''; ?>"><i
                                            class="bi bi-cart-check"></i>Cost</span>
                                    <span class="pm-pill <?php echo $ss ? 'is-on' : ''; ?>"><i
                                            class="bi bi-tag"></i>Selling</span>
                                </div>
                            </td>
                            <?php if ($is_superadmin): ?>
                                <td><span class="pm-badge pm-badge-muted"><i
                                            class="bi bi-geo-alt"></i><?php echo htmlspecialchars($p->site_code ?? 'N/A'); ?></span>
                                </td>
                            <?php endif; ?>
                            <td class="text-end">
                                <div class="pm-actions">
                                    <button class="pm-icon-btn"
                                        onclick="openViewProductModal(<?php echo (int) $p->product_id; ?>)" title="View"><i
                                            class="bi bi-eye"></i></button>
                                    <button class="pm-icon-btn"
                                        onclick="openEditProductModal(<?php echo (int) $p->product_id; ?>)" title="Edit"><i
                                            class="bi bi-pencil-square"></i></button>
                                    <button class="pm-icon-btn danger"
                                        onclick="openDeleteProductModal(<?php echo (int) $p->product_id; ?>)" title="Delete"><i
                                            class="bi bi-trash3"></i></button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr class="empty-row">
                        <td colspan="<?php echo $is_superadmin ? 12 : 11; ?>">
                            <div class="pm-empty">
                                <i class="bi bi-inbox d-block mb-2"></i>
                                <div class="fw-medium text-dark mb-1">No products found</div>
                                <div class="small">Get started by adding your first product.</div>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ============ ADD MODAL (Order-style header) ============ -->
<div class="modal fade pm-modal" id="addProductModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-gradient-to-r from-primary to-indigo text-white border-0">
                <h5 class="modal-title fw-bold"><i class="bi bi-box-seam me-2"></i>Add Products</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="addProductForm" method="post" action="<?php echo base_url('product/add'); ?>" autocomplete="off"
                onsubmit="return submitAddProduct(event)">
                <div class="modal-body p-4">

                    <div class="pm-section-title">Category &amp; Subcategory</div>
                    <div class="row g-3 mb-4">
                        <?php if ($is_superadmin): ?>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold text-dark">Site Code <span
                                        class="text-danger">*</span></label>
                                <select class="form-select form-control-lg" name="site_code" id="add_site_code" required>
                                    <option value="">Select Site Code</option>
                                    <?php foreach (($site_codes_for_dropdown ?? []) as $sc): ?>
                                        <?php $v = is_array($sc) ? ($sc['site_code'] ?? '') : ($sc->site_code ?? ''); ?>
                                        <option value="<?php echo htmlspecialchars($v); ?>"><?php echo htmlspecialchars($v); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        <?php endif; ?>
                        <div class="<?php echo $is_superadmin ? 'col-md-4' : 'col-md-6'; ?>">
                            <label class="form-label fw-semibold text-dark">Category <span
                                    class="text-danger">*</span></label>
                            <select class="form-select form-control-lg" name="category_id" id="add_category_id"
                                required>
                                <option value="">Select Category</option>
                                <?php foreach (($categories ?? []) as $c): ?>
                                    <option value="<?php echo (int) $c->category_id; ?>">
                                        <?php echo htmlspecialchars($c->category_name); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="<?php echo $is_superadmin ? 'col-md-4' : 'col-md-6'; ?>">
                            <label class="form-label fw-semibold text-dark">Subcategory <span
                                    class="text-danger">*</span></label>
                            <select class="form-select form-control-lg" name="subcategory_id" id="add_subcategory_id"
                                required>
                                <option value="">Select Subcategory</option>
                                <?php foreach (($subcategories ?? []) as $s): ?>
                                    <option value="<?php echo (int) $s->subcategory_id; ?>"
                                        data-category-id="<?php echo (int) $s->category_id; ?>">
                                        <?php echo htmlspecialchars($s->subcategory_name); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="pm-section-title">Products</div>
                    <div id="productRows"></div>

                    <button type="button" class="pm-add-another mt-2" onclick="addProductRow()">
                        <i class="bi bi-plus-lg me-1"></i>Add Another Product
                    </button>

                </div>
                <div class="modal-footer border-0 p-4 bg-light d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-outline-secondary btn-lg px-4"
                        data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-lg px-4"><i
                            class="bi bi-check-lg me-2"></i>Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============ EDIT MODAL ============ -->
<div class="modal fade pm-modal" id="editProductModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-gradient-to-r from-warning to-orange text-white border-0">
                <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Edit Product</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="editProductForm" method="post" action="#" autocomplete="off"
                onsubmit="return submitEditProduct(event)">
                <div class="modal-body p-4">
                    <input type="hidden" name="product_id" id="edit_product_id">

                    <div class="pm-section-title">Category &amp; Subcategory</div>
                    <div class="row g-3 mb-4">
                        <?php if ($is_superadmin): ?>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold text-dark">Site Code <span
                                        class="text-danger">*</span></label>
                                <select class="form-select form-control-lg" name="site_code" id="edit_site_code" required>
                                    <option value="">Select Site Code</option>
                                    <?php foreach (($site_codes_for_dropdown ?? []) as $sc): ?>
                                        <?php $v = is_array($sc) ? ($sc['site_code'] ?? '') : ($sc->site_code ?? ''); ?>
                                        <option value="<?php echo htmlspecialchars($v); ?>"><?php echo htmlspecialchars($v); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        <?php endif; ?>
                        <div class="<?php echo $is_superadmin ? 'col-md-4' : 'col-md-6'; ?>">
                            <label class="form-label fw-semibold text-dark">Category <span
                                    class="text-danger">*</span></label>
                            <select class="form-select form-control-lg" name="category_id" id="edit_category_id"
                                required>
                                <option value="">Select Category</option>
                                <?php foreach (($categories ?? []) as $c): ?>
                                    <option value="<?php echo (int) $c->category_id; ?>">
                                        <?php echo htmlspecialchars($c->category_name); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="<?php echo $is_superadmin ? 'col-md-4' : 'col-md-6'; ?>">
                            <label class="form-label fw-semibold text-dark">Subcategory <span
                                    class="text-danger">*</span></label>
                            <select class="form-select form-control-lg" name="subcategory_id" id="edit_subcategory_id"
                                required>
                                <option value="">Select Subcategory</option>
                                <?php foreach (($subcategories ?? []) as $s): ?>
                                    <option value="<?php echo (int) $s->subcategory_id; ?>"
                                        data-category-id="<?php echo (int) $s->category_id; ?>">
                                        <?php echo htmlspecialchars($s->subcategory_name); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="pm-section-title">Product</div>
                    <div class="pm-row-card">
                        <div class="pm-row-band">
                            <div class="row g-2 align-items-end">
                                <div class="col-lg-3 col-md-6">
                                    <label class="form-label">Product Name</label>
                                    <input type="text" class="form-control" name="product_name" id="edit_product_name"
                                        maxlength="100" required>
                                </div>
                                <div class="col-lg-1 col-md-3 col-6">
                                    <label class="form-label">Stock</label>
                                    <input type="number" class="form-control" name="product_quantity"
                                        id="edit_product_quantity" min="0" step="1" required>
                                </div>
                                <div class="col-lg-2 col-md-3 col-6">
                                    <label class="form-label">Colour</label>
                                    <select class="form-select" name="colour_id" id="edit_colour_id" required>
                                        <option value="">Colour</option>
                                        <?php foreach (($colours ?? []) as $co): ?>
                                            <option value="<?php echo (int) $co->colour_id; ?>">
                                                <?php echo htmlspecialchars($co->colour_name); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-lg-1 col-md-2 col-6">
                                    <label class="form-label">Unit</label>
                                    <select class="form-select" name="unit_id" id="edit_unit_id" required>
                                        <option value="">Unit</option>
                                        <?php foreach (($units ?? []) as $u): ?>
                                            <option value="<?php echo (int) $u->unit_id; ?>">
                                                <?php echo htmlspecialchars($u->unit_name); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-lg-1 col-md-2 col-6">
                                    <label class="form-label">GST</label>
                                    <select class="form-select" name="gst_id" id="edit_gst_id">
                                        <option value="">—</option>
                                        <?php foreach (($gsts ?? []) as $g): ?>
                                            <option value="<?php echo (int) $g->gst_id; ?>">
                                                <?php echo htmlspecialchars($g->gst); ?>%
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="pm-row-band">
                            <div class="row g-2 align-items-end">
                                <div class="col-lg-3 col-md-6 col-6">
                                    <label class="form-label">Cost Price ₹</label>
                                    <div class="pm-price-wrap">
                                        <span class="pm-price-symbol">₹</span>
                                        <input type="number" class="form-control" name="cost_price" id="edit_cost_price"
                                            min="0" step="0.01" required>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-6">
                                    <label class="form-label">Selling Price ₹</label>
                                    <div class="pm-price-wrap">
                                        <span class="pm-price-symbol">₹</span>
                                        <input type="number" class="form-control" name="selling_price"
                                            id="edit_selling_price" min="0" step="0.01" required>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-12 col-12">
                                    <label class="form-label">Show while ordering</label>
                                    <div>
                                        <div class="pm-seg">
                                            <input type="checkbox" id="edit_show_cost_price" name="show_cost_price"
                                                value="1">
                                            <label for="edit_show_cost_price"><i
                                                    class="bi bi-cart-check"></i>Cost</label>
                                            <input type="checkbox" id="edit_show_selling_price"
                                                name="show_selling_price" value="1">
                                            <label for="edit_show_selling_price"><i
                                                    class="bi bi-tag"></i>Selling</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 bg-light d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-outline-secondary btn-lg px-4"
                        data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning btn-lg px-4"><i
                            class="bi bi-check-lg me-2"></i>Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============ VIEW MODAL (Order-style detail cards) ============ -->
<div class="modal fade pm-modal" id="viewProductModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-gradient-to-r from-success to-green text-white border-0">
                <h5 class="modal-title fw-bold"><i class="bi bi-info-circle me-2"></i>Product Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="detail-card p-3 bg-light rounded-3 border-0">
                            <label class="form-label fw-semibold text-muted small text-uppercase">Product</label>
                            <p class="fw-bold text-dark mb-0" id="view_product_name"></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="detail-card p-3 bg-light rounded-3 border-0">
                            <label class="form-label fw-semibold text-muted small text-uppercase">Category</label>
                            <p class="fw-bold text-dark mb-0" id="view_category_name"></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="detail-card p-3 bg-light rounded-3 border-0">
                            <label class="form-label fw-semibold text-muted small text-uppercase">Subcategory</label>
                            <p class="fw-bold text-dark mb-0" id="view_subcategory_name"></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="detail-card p-3 bg-light rounded-3 border-0">
                            <label class="form-label fw-semibold text-muted small text-uppercase">Colour</label>
                            <p class="fw-bold text-dark mb-0" id="view_colour_name"></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="detail-card p-3 bg-light rounded-3 border-0">
                            <label class="form-label fw-semibold text-muted small text-uppercase">Unit</label>
                            <p class="fw-bold text-dark mb-0" id="view_unit_name"></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="detail-card p-3 bg-light rounded-3 border-0">
                            <label class="form-label fw-semibold text-muted small text-uppercase">GST</label>
                            <p class="fw-bold text-dark mb-0" id="view_gst"></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="detail-card p-3 bg-light rounded-3 border-0">
                            <label class="form-label fw-semibold text-muted small text-uppercase">Cost Price</label>
                            <p class="fw-bold text-dark mb-0" id="view_cost_price"></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="detail-card p-3 bg-light rounded-3 border-0">
                            <label class="form-label fw-semibold text-muted small text-uppercase">Selling Price</label>
                            <p class="fw-bold text-dark mb-0" id="view_selling_price"></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="detail-card p-3 bg-light rounded-3 border-0">
                            <label class="form-label fw-semibold text-muted small text-uppercase">Stock</label>
                            <p class="fw-bold text-dark mb-0" id="view_product_quantity"></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="detail-card p-3 bg-light rounded-3 border-0">
                            <label class="form-label fw-semibold text-muted small text-uppercase">Ordering Show</label>
                            <p class="fw-bold text-dark mb-0" id="view_show"></p>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="detail-card p-3 bg-light rounded-3 border-0">
                            <label class="form-label fw-semibold text-muted small text-uppercase">Created</label>
                            <p class="fw-bold text-dark mb-0" id="view_product_created"></p>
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

<!-- ============ DELETE MODAL ============ -->
<div class="modal fade pm-modal" id="confirmDeleteProductModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-body text-center p-4">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3"
                    style="width:80px;height:80px;background:#fef2f2;">
                    <i class="bi bi-exclamation-triangle-fill text-danger fs-1"></i>
                </div>
                <h6 class="fw-bold mb-2">Delete this product?</h6>
                <p class="text-muted small mb-4">This action will hide the product from listings and ordering.</p>
                <div class="d-flex gap-2 justify-content-center">
                    <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger px-4" id="btnConfirmDeleteProduct"
                        onclick="confirmDeleteProductNow()">Delete</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ============ MESSAGE MODAL (Order-style header) ============ -->
<div class="modal fade pm-modal" id="productMessageModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-header" id="productMessageModalHeader">
                <h5 class="modal-title" id="productMessageModalTitle">Message</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <p class="mb-0" id="productMessageModalBody"></p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-primary px-4" id="productMessageModalOkBtn"
                    data-bs-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>

<script>
    var PRODUCT_BASE_URL = '<?php echo rtrim(base_url(), "/") . "/"; ?>';
    var PRODUCT_USER_ROLE = '<?php echo isset($user_role) ? $user_role : ""; ?>';

    var P_COLOURS = <?php echo json_encode(array_map(function ($c) {
        return ['id' => (int) $c->colour_id, 'name' => $c->colour_name];
    }, $colours ?: [])); ?>;
    var P_UNITS = <?php echo json_encode(array_map(function ($u) {
        return ['id' => (int) $u->unit_id, 'name' => $u->unit_name];
    }, $units ?: [])); ?>;
    var P_GSTS = <?php echo json_encode(array_map(function ($g) {
        return ['id' => (int) $g->gst_id, 'gst' => $g->gst];
    }, $gsts ?: [])); ?>;

    function escapeAttr(s) { return String(s).replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;').replace(/>/g, '&gt;'); }

    function showProductBootstrapModal(id) {
        var el = document.getElementById(id); if (!el || typeof bootstrap === 'undefined' || !bootstrap.Modal) return;
        try { bootstrap.Modal.getOrCreateInstance(el).show(); } catch (e) { }
    }
    function hideProductBootstrapModal(id) {
        var el = document.getElementById(id); if (!el || typeof bootstrap === 'undefined' || !bootstrap.Modal) return;
        try { var i = bootstrap.Modal.getInstance(el); if (i) i.hide(); } catch (e) { }
    }

    var _productMessageRedirectUrl = null;
    window.showProductMessage = function (type, title, message, redirectUrl) {
        _productMessageRedirectUrl = redirectUrl || null;
        var h = document.getElementById('productMessageModalHeader'),
            t = document.getElementById('productMessageModalTitle'),
            b = document.getElementById('productMessageModalBody'),
            o = document.getElementById('productMessageModalOkBtn');
        h.className = 'modal-header';
        if (type === 'success') { h.classList.add('bg-success', 'text-white'); t.innerHTML = '<i class="bi bi-check-circle-fill me-2"></i>' + (title || 'Success'); o.className = 'btn btn-success px-4'; }
        else if (type === 'error') { h.classList.add('bg-danger', 'text-white'); t.innerHTML = '<i class="bi bi-exclamation-triangle-fill me-2"></i>' + (title || 'Error'); o.className = 'btn btn-danger px-4'; }
        else if (type === 'warning') { h.classList.add('bg-warning'); t.innerHTML = '<i class="bi bi-exclamation-circle-fill me-2"></i>' + (title || 'Warning'); o.className = 'btn btn-warning px-4'; }
        else { h.classList.add('bg-primary', 'text-white'); t.innerHTML = '<i class="bi bi-info-circle-fill me-2"></i>' + (title || 'Message'); o.className = 'btn btn-primary px-4'; }
        b.innerHTML = message || '';
        showProductBootstrapModal('productMessageModal');
    };
    document.addEventListener('DOMContentLoaded', function () {
        var m = document.getElementById('productMessageModal'); if (!m) return;
        m.addEventListener('hidden.bs.modal', function () {
            if (_productMessageRedirectUrl) { var u = _productMessageRedirectUrl; _productMessageRedirectUrl = null; window.location.replace(u); }
        });
    });

    function buildColourOptions(selected) {
        var h = '<option value="">Colour</option>';
        P_COLOURS.forEach(function (c) { h += '<option value="' + c.id + '"' + (String(selected) === String(c.id) ? ' selected' : '') + '>' + escapeAttr(c.name) + '</option>'; });
        return h;
    }
    function buildUnitOptions(selected) {
        var h = '<option value="">Unit</option>';
        P_UNITS.forEach(function (u) { h += '<option value="' + u.id + '"' + (String(selected) === String(u.id) ? ' selected' : '') + '>' + escapeAttr(u.name) + '</option>'; });
        return h;
    }
    function buildGstOptions(selected) {
        var h = '<option value="">—</option>';
        P_GSTS.forEach(function (g) { h += '<option value="' + g.id + '"' + (String(selected) === String(g.id) ? ' selected' : '') + '>' + escapeAttr(g.gst) + '%</option>'; });
        return h;
    }

    function renumberProductRows() {
        var container = document.getElementById('productRows');
        if (!container) return;
        var cards = container.querySelectorAll('.product-row-item');
        cards.forEach(function (card, i) {
            var badge = card.querySelector('.pm-row-badge');
            if (badge) badge.textContent = '#' + (i + 1);
            var idx = card.getAttribute('data-row-index') || i;
            var lblCost = card.querySelector('label[for^="show_cost_"]');
            var inpCost = card.querySelector('.p-show-cost');
            if (inpCost) inpCost.id = 'show_cost_' + idx;
            if (lblCost) lblCost.setAttribute('for', 'show_cost_' + idx);
            var lblSell = card.querySelector('label[for^="show_selling_"]');
            var inpSell = card.querySelector('.p-show-selling');
            if (inpSell) inpSell.id = 'show_selling_' + idx;
            if (lblSell) lblSell.setAttribute('for', 'show_selling_' + idx);
        });
    }

    var _pmRowIndex = 0;

    function addProductRow(data) {
        data = data || {};
        var container = document.getElementById('productRows');
        if (!container) return;
        var idx = _pmRowIndex++;
        var row = document.createElement('div');
        row.className = 'pm-row-card product-row-item';
        row.setAttribute('data-row-index', idx);

        var showCost = data.show_cost_price ? 'checked' : '';
        var showSelling = data.show_selling_price ? 'checked' : '';

        row.innerHTML =
            '<span class="pm-row-badge">#' + (container.querySelectorAll('.product-row-item').length + 1) + '</span>' +
            '<div class="pm-row-band">' +
            '<div class="row g-2 align-items-end">' +
            '<div class="col-lg-3 col-md-6">' +
            '<label class="form-label">Product Name</label>' +
            '<input type="text" class="form-control p-name" name="product_name[]" maxlength="100" ' +
            'placeholder="Product Name" value="' + (data.product_name ? escapeAttr(data.product_name) : '') + '">' +
            '</div>' +
            '<div class="col-lg-1 col-md-3 col-6">' +
            '<label class="form-label">Stock</label>' +
            '<input type="number" class="form-control p-stock" name="product_quantity[]" min="0" step="1" ' +
            'placeholder="0" value="' + (data.product_quantity !== undefined ? data.product_quantity : '') + '">' +
            '</div>' +
            '<div class="col-lg-2 col-md-3 col-6">' +
            '<label class="form-label">Colour</label>' +
            '<select class="form-select p-colour" name="colour_id[]">' + buildColourOptions(data.colour_id) + '</select>' +
            '</div>' +
            '<div class="col-lg-1 col-md-2 col-6">' +
            '<label class="form-label">Unit</label>' +
            '<select class="form-select p-unit" name="unit_id[]">' + buildUnitOptions(data.unit_id) + '</select>' +
            '</div>' +
            '<div class="col-lg-1 col-md-2 col-6">' +
            '<label class="form-label">GST</label>' +
            '<select class="form-select p-gst" name="gst_id[]">' + buildGstOptions(data.gst_id) + '</select>' +
            '</div>' +
            '<div class="col-lg-4 col-md-12 col-12">' +
            '<label class="form-label" style="display: none;">Row Actions</label>' +
            '<div class="d-flex justify-content-lg-end justify-content-start">' +
            '<div class="pm-stepper" role="group" aria-label="Row actions">' +
            '<button type="button" class="pm-step-add" onclick="addProductRow()" title="Add another row">' +
            '<i class="bi bi-plus-lg"></i>' +
            '</button>' +
            '<button type="button" class="pm-step-remove" onclick="removeProductRow(this)" title="Remove this row">' +
            '<i class="bi bi-dash-lg"></i>' +
            '</button>' +
            '</div>' +
            '</div>' +
            '</div>' +
            '</div>' +
            '</div>' +
            '<div class="pm-row-band">' +
            '<div class="row g-2 align-items-end">' +
            '<div class="col-lg-3 col-md-6 col-6">' +
            '<label class="form-label">Cost Price ₹</label>' +
            '<div class="pm-price-wrap">' +
            '<span class="pm-price-symbol">₹</span>' +
            '<input type="number" class="form-control p-cost" name="cost_price[]" min="0" step="0.01" ' +
            'placeholder="0.00" value="' + (data.cost_price !== undefined ? data.cost_price : '') + '">' +
            '</div>' +
            '</div>' +
            '<div class="col-lg-3 col-md-6 col-6">' +
            '<label class="form-label">Selling Price ₹</label>' +
            '<div class="pm-price-wrap">' +
            '<span class="pm-price-symbol">₹</span>' +
            '<input type="number" class="form-control p-selling" name="selling_price[]" min="0" step="0.01" ' +
            'placeholder="0.00" value="' + (data.selling_price !== undefined ? data.selling_price : '') + '">' +
            '</div>' +
            '</div>' +
            '<div class="col-lg-6 col-md-12 col-12">' +
            '<label class="form-label">Show while ordering</label>' +
            '<div>' +
            '<div class="pm-seg">' +
            '<input type="checkbox" class="p-show-cost" id="show_cost_' + idx + '" name="show_cost_price[]" value="1" ' + showCost + '>' +
            '<label for="show_cost_' + idx + '" title="Show Cost Price in ordering"><i class="bi bi-cart-check"></i>Cost</label>' +
            '<input type="checkbox" class="p-show-selling" id="show_selling_' + idx + '" name="show_selling_price[]" value="1" ' + showSelling + '>' +
            '<label for="show_selling_' + idx + '" title="Show Selling Price in ordering"><i class="bi bi-tag"></i>Selling</label>' +
            '</div>' +
            '</div>' +
            '</div>' +
            '</div>' +
            '</div>';

        container.appendChild(row);
        renumberProductRows();
    }

    function removeProductRow(btn) {
        var container = document.getElementById('productRows');
        if (!container) return;
        if (container.querySelectorAll('.product-row-item').length <= 1) {
            showProductMessage('warning', 'Cannot Remove', 'At least one product row is required.');
            return;
        }
        var row = btn.closest('.product-row-item');
        if (row) row.remove();
        renumberProductRows();
    }

    function filterSubcategoriesByCategory(catId, subId, keep) {
        var catVal = $('#' + catId).val();
        var $sub = $('#' + subId);
        if (!$sub.length) return;
        $sub.find('option').each(function () {
            var $o = $(this);
            if ($o.val() === '') return;
            var oc = $o.attr('data-category-id') || '';
            $o.toggle(!catVal || oc === catVal);
        });
        if (keep) { var $sel = $sub.find('option[value="' + keep + '"]'); if ($sel.length) $sel.show(); $sub.val(keep); }
        else $sub.val('');
    }

    function openViewProductModal(id) {
        if (!id) return;
        $.ajax({ url: PRODUCT_BASE_URL + 'product/view/' + id, type: 'GET', dataType: 'json', cache: false })
            .done(function (res) {
                if (res && res.status === 'success' && res.data) {
                    var d = res.data;
                    var cost = parseFloat(d.cost_price || 0);
                    var selling = parseFloat(d.selling_price || d.product_price || 0);
                    $('#view_product_name').text(d.product_name || '');
                    $('#view_category_name').text(d.category_name || 'N/A');
                    $('#view_subcategory_name').text(d.subcategory_name || 'N/A');
                    $('#view_colour_name').text(d.colour_name || 'N/A');
                    $('#view_unit_name').text(d.unit_name || 'N/A');
                    $('#view_gst').text(d.gst ? d.gst + '%' : '—');
                    $('#view_cost_price').text('₹ ' + cost.toFixed(2));
                    $('#view_selling_price').text('₹ ' + selling.toFixed(2));
                    $('#view_product_quantity').text(d.product_quantity || 0);
                    var show = []; if (d.show_cost_price) show.push('Cost'); if (d.show_selling_price) show.push('Selling');
                    $('#view_show').text(show.length ? show.join(' + ') : '—');
                    $('#view_product_created').text(d.product_created || '');
                    showProductBootstrapModal('viewProductModal');
                } else {
                    showProductMessage('error', 'Error', (res && res.message) || 'Unable to fetch details');
                }
            }).fail(function (xhr) {
                showProductMessage('error', 'Error', 'Server error ' + xhr.status + ' while fetching product.');
            });
    }

    function openEditProductModal(id) {
        if (!id) return;
        $.ajax({ url: PRODUCT_BASE_URL + 'product/view/' + id, type: 'GET', dataType: 'json', cache: false })
            .done(function (res) {
                if (res && res.status === 'success' && res.data) {
                    var d = res.data;
                    $('#edit_product_id').val(d.product_id);
                    $('#edit_category_id').val(String(d.category_id));
                    filterSubcategoriesByCategory('edit_category_id', 'edit_subcategory_id', String(d.subcategory_id));
                    $('#edit_product_name').val(d.product_name);
                    $('#edit_product_quantity').val(d.product_quantity);
                    $('#edit_colour_id').val(String(d.colour_id));
                    $('#edit_unit_id').val(String(d.unit_id));
                    $('#edit_gst_id').val(d.gst_id ? String(d.gst_id) : '');
                    $('#edit_cost_price').val(d.cost_price || 0);
                    $('#edit_selling_price').val(d.selling_price || d.product_price || 0);
                    $('#edit_show_cost_price').prop('checked', !!parseInt(d.show_cost_price));
                    $('#edit_show_selling_price').prop('checked', !!parseInt(d.show_selling_price));
                    if ($('#edit_site_code').length) {
                        var cur = d.site_code || '';
                        if (cur && !$('#edit_site_code').find('option[value="' + cur + '"]').length)
                            $('#edit_site_code').append('<option value="' + cur + '">' + cur + ' (current)</option>');
                        $('#edit_site_code').val(cur);
                    }
                    showProductBootstrapModal('editProductModal');
                } else {
                    showProductMessage('error', 'Error', (res && res.message) || 'Unable to fetch details');
                }
            }).fail(function (xhr) {
                showProductMessage('error', 'Error', 'Server error ' + xhr.status + ' while loading product.');
            });
    }

    var _productDeleteId = null;
    function openDeleteProductModal(id) { if (!id) return; _productDeleteId = id; showProductBootstrapModal('confirmDeleteProductModal'); }
    function confirmDeleteProductNow() {
        if (!_productDeleteId) return;
        var id = _productDeleteId;
        try { hideProductBootstrapModal('confirmDeleteProductModal'); } catch (e) { }
        $.ajax({ url: PRODUCT_BASE_URL + 'product/delete/' + encodeURIComponent(id), type: 'POST', dataType: 'json', cache: false })
            .done(function (res) {
                if (res && res.status === 'success') {
                    _productDeleteId = null;
                    showProductMessage('success', 'Deleted', res.message || 'Product deleted successfully.', PRODUCT_BASE_URL + 'product');
                } else {
                    showProductMessage('error', 'Delete Failed', (res && res.message) || 'Failed to delete product.');
                }
            }).fail(function (xhr) {
                showProductMessage('error', 'Error', 'Server error ' + xhr.status + ' while deleting product.');
            });
    }

    function submitAddProduct(e) {
        if (e) e.preventDefault();
        if (PRODUCT_USER_ROLE === 'Superadmin' && !$('#add_site_code').val()) {
            showProductMessage('error', 'Error', 'Please select a Site Code.'); return false;
        }
        var rows = document.querySelectorAll('#productRows .product-row-item');
        if (rows.length === 0) { showProductMessage('error', 'Error', 'Please add at least one product row.'); return false; }

        var valid = 0;
        for (var i = 0; i < rows.length; i++) {
            var r = rows[i];
            var n = r.querySelector('.p-name').value.trim();
            var q = r.querySelector('.p-stock').value;
            var c = r.querySelector('.p-colour').value;
            var u = r.querySelector('.p-unit').value;
            var cp = r.querySelector('.p-cost').value;
            var sp = r.querySelector('.p-selling').value;
            var sc = r.querySelector('.p-show-cost').checked;
            var ss = r.querySelector('.p-show-selling').checked;

            if (n === '' && q === '' && c === '' && u === '' && cp === '' && sp === '') continue;

            if (n === '') { showProductMessage('error', 'Error', 'Row ' + (i + 1) + ': Product Name is required.'); return false; }
            if (q === '' || isNaN(q) || parseInt(q, 10) < 0) { showProductMessage('error', 'Error', 'Row ' + (i + 1) + ': Stock must be a non-negative integer.'); return false; }
            if (c === '') { showProductMessage('error', 'Error', 'Row ' + (i + 1) + ': Please select a Colour.'); return false; }
            if (u === '') { showProductMessage('error', 'Error', 'Row ' + (i + 1) + ': Please select a Unit.'); return false; }
            if (cp === '' || isNaN(cp) || parseFloat(cp) < 0) { showProductMessage('error', 'Error', 'Row ' + (i + 1) + ': Cost Price must be a non-negative number.'); return false; }
            if (sp === '' || isNaN(sp) || parseFloat(sp) < 0) { showProductMessage('error', 'Error', 'Row ' + (i + 1) + ': Selling Price must be a non-negative number.'); return false; }
            if (!sc && !ss) { showProductMessage('error', 'Error', 'Row ' + (i + 1) + ': Tick at least one of Cost / Selling to show while ordering.'); return false; }
            valid++;
        }
        if (valid === 0) { showProductMessage('error', 'Error', 'Please fill at least one complete product row.'); return false; }

        $.ajax({ url: PRODUCT_BASE_URL + 'product/add', type: 'POST', data: $('#addProductForm').serialize(), dataType: 'json', cache: false })
            .done(function (res) {
                if (res && res.status === 'success') {
                    hideProductBootstrapModal('addProductModal');
                    showProductMessage('success', 'Success', res.message, PRODUCT_BASE_URL + 'product');
                } else {
                    showProductMessage('error', 'Error', (res && res.message) || 'Failed to add product');
                }
            }).fail(function (xhr) {
                showProductMessage('error', 'Error', 'Server error ' + xhr.status + ' while adding product.');
            });
        return false;
    }

    function submitEditProduct(e) {
        if (e) e.preventDefault();
        var id = $('#edit_product_id').val();
        if (!id) { showProductMessage('error', 'Error', 'Missing product ID'); return false; }
        if (PRODUCT_USER_ROLE === 'Superadmin' && !$('#edit_site_code').val()) {
            showProductMessage('error', 'Error', 'Please select a Site Code.'); return false;
        }

        var sc = $('#edit_show_cost_price').is(':checked');
        var ss = $('#edit_show_selling_price').is(':checked');
        if (!sc && !ss) { showProductMessage('error', 'Error', 'Tick at least one of Cost / Selling to show while ordering.'); return false; }

        var data = $('#editProductForm').serialize();
        if (!sc) data += '&show_cost_price=0';
        if (!ss) data += '&show_selling_price=0';

        $.ajax({ url: PRODUCT_BASE_URL + 'product/edit/' + encodeURIComponent(id), type: 'POST', data: data, dataType: 'json', cache: false })
            .done(function (res) {
                if (res && res.status === 'success') {
                    hideProductBootstrapModal('editProductModal');
                    showProductMessage('success', 'Success', res.message, PRODUCT_BASE_URL + 'product');
                } else {
                    showProductMessage('error', 'Error', (res && res.message) || 'Failed to update product');
                }
            }).fail(function (xhr) {
                showProductMessage('error', 'Error', 'Server error ' + xhr.status + ' while updating product.');
            });
        return false;
    }

    function applyProductFilters() {
        var search = (($('#searchProduct').val() || '').toString()).toLowerCase().trim();
        var catId = ($('#filterCategory').val() || '').toString();
        var colId = ($('#filterColour').val() || '').toString();
        var unitId = ($('#filterUnit').val() || '').toString();
        var visible = 0;
        $('#productTableBody tr.product-row').each(function () {
            var $r = $(this);
            var rs = ($r.attr('data-search') || '').toLowerCase();
            var rc = ($r.attr('data-category-id') || '').toString();
            var rco = ($r.attr('data-colour-id') || '').toString();
            var ru = ($r.attr('data-unit-id') || '').toString();
            var show = (!search || rs.indexOf(search) > -1) && (!catId || rc === catId) && (!colId || rco === colId) && (!unitId || ru === unitId);
            $r.toggle(show); if (show) visible++;
        });
        $('#productTableCount').text(visible + ' record' + (visible !== 1 ? 's' : ''));
        var $empty = $('#productTableBody tr.empty-row'), $nr = $('#productTableBody tr.no-result-row');
        var colspan = $('#productTable thead tr th').length;
        if (visible === 0) {
            if ($empty.length) $empty.hide();
            if (!$nr.length) {
                $('#productTableBody').append('<tr class="no-result-row"><td colspan="' + colspan + '" class="text-center py-4 text-muted"><i class="bi bi-funnel me-2"></i>No products match your search or filters.</td></tr>');
            }
        } else {
            if ($nr.length) $nr.remove();
            if ($empty.length) $empty.show();
        }
    }
    function resetProductFilters() {
        $('#searchProduct').val(''); $('#filterCategory').val(''); $('#filterColour').val(''); $('#filterUnit').val('');
        applyProductFilters();
    }

    function initProductFilters() {
        applyProductFilters();
        $('#searchProduct').off('keyup input').on('keyup input', applyProductFilters);
        $('#filterCategory,#filterColour,#filterUnit').off('change').on('change', applyProductFilters);
        $('#btnResetFilters').off('click').on('click', resetProductFilters);
        $('#add_category_id').off('change').on('change', function () { filterSubcategoriesByCategory('add_category_id', 'add_subcategory_id', null); });
        $('#edit_category_id').off('change').on('change', function () { filterSubcategoriesByCategory('edit_category_id', 'edit_subcategory_id', null); });
    }
    (function waitForJQuery() {
        if (typeof window.jQuery === 'undefined') { setTimeout(waitForJQuery, 30); return; }
        jQuery(function () { initProductFilters(); });
    })();
    (function initAddRows() {
        document.addEventListener('DOMContentLoaded', function () {
            var m = document.getElementById('addProductModal'); if (!m) return;
            m.addEventListener('shown.bs.modal', function () {
                var c = document.getElementById('productRows');
                if (c && c.querySelectorAll('.product-row-item').length === 0) addProductRow();
            });
        });
    })();
</script>