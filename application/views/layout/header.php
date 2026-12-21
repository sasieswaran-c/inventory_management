<?php
// Set timezone to Asia/Kolkata (IST) so any date() call below
// shows correct local time.
date_default_timezone_set('Asia/Kolkata');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? $title : 'Inventory Management'; ?> - Inventory Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-bg: #1e293b;
            --sidebar-hover: #334155;
            --sidebar-active: #0ea5e9;
            --accent: #0ea5e9;
            --sidebar-width: 260px;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f1f5f9;
            color: #334155;
            overflow-x: hidden;
        }

        /* ---------- Sidebar ---------- */
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #3a5b90 0%, #0f172a 80%);
            color: white;
            padding-top: 24px;
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            z-index: 1040;
            display: flex;
            flex-direction: column;
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease;
        }

        .sidebar-brand {
            text-align: center;
            padding: 0 20px 24px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            margin-bottom: 16px;
        }

        .sidebar-brand h4 {
            font-weight: 700;
            margin-bottom: 2px;
            letter-spacing: 0.5px;
        }

        .sidebar-brand p {
            font-size: 0.75rem;
            color: #94a3b8;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 1.5px;
        }

        .sidebar nav {
            flex: 1;
            overflow-y: auto;
        }

        .sidebar a {
            color: #cbd5e1;
            padding: 13px 22px;
            display: flex;
            align-items: center;
            text-decoration: none;
            transition: all 0.25s ease;
            border-left: 4px solid transparent;
            font-size: 0.95rem;
        }

        .sidebar a:hover {
            background-color: var(--sidebar-hover);
            color: #fff;
            border-left-color: var(--sidebar-active);
            padding-left: 26px;
        }

        .sidebar a.active {
            background-color: rgba(14, 165, 233, 0.15);
            color: #fff;
            border-left-color: var(--sidebar-active);
            font-weight: 600;
        }

        .sidebar a i {
            margin-right: 12px;
            width: 22px;
            font-size: 1.05rem;
        }

        /* ---------- Sidebar Footer (compact logout) ---------- */
        .sidebar-footer {
            padding: 12px 16px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            background: rgba(0, 0, 0, 0.15);
        }

        .sidebar-logout {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 6px 14px;
            background: rgba(239, 68, 68, 0.15);
            color: #fca5a5;
            border: 1px solid rgba(239, 68, 68, 0.35);
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.25s ease;
            line-height: 1;
        }

        .sidebar-logout i {
            font-size: 0.85rem;
        }

        .sidebar-logout:hover {
            background: #ef4444;
            color: #fff;
            border-color: #ef4444;
        }

        /* Sidebar backdrop for mobile/tablet */
        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.5);
            z-index: 1030;
        }

        /* ---------- Content ---------- */
        .content {
            margin-left: var(--sidebar-width);
            padding: 88px 28px 28px;
            min-height: 100vh;
            transition: margin-left 0.3s ease;
        }

        /* ---------- Top Navbar ---------- */
        .navbar {
            background-color: #ffffff;
            box-shadow: 0 1px 12px rgba(0, 0, 0, 0.06);
            padding: 14px 28px;
            position: fixed;
            top: 0;
            left: var(--sidebar-width);
            right: 0;
            z-index: 1035;
            height: 64px;
            transition: left 0.3s ease;
        }

        .navbar .navbar-brand {
            font-weight: 700;
            color: #1e293b;
            font-size: 1.05rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .navbar .navbar-brand i {
            color: var(--accent);
            font-size: 1.3rem;
        }

        /* Top-right user role badge */
        .navbar-role {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 0.85rem;
            font-weight: 600;
            color: #475569;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            padding: 7px 14px;
            border-radius: 30px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .navbar-role i {
            color: var(--accent);
            font-size: 0.95rem;
        }

        /* Toggler button styling */
        .sidebar-toggler {
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            border-radius: 8px;
            padding: 6px 10px;
            color: #1e293b;
            font-size: 1.2rem;
            line-height: 1;
            cursor: pointer;
        }

        .sidebar-toggler:hover {
            background: #e2e8f0;
        }

        /* ---------- Tablet & Mobile (<= 991px) ---------- */
        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
                width: var(--sidebar-width);
                height: 100vh;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .sidebar-backdrop.show {
                display: block;
            }

            .content {
                margin-left: 0;
                padding: 80px 18px 20px;
            }

            .navbar {
                left: 0;
                padding: 12px 16px;
                height: 60px;
            }
        }

        /* ---------- Small phones ---------- */
        @media (max-width: 576px) {
            .navbar .navbar-brand {
                font-size: 0.95rem;
            }

            .navbar-role {
                font-size: 0.7rem;
                padding: 4px 9px;
                gap: 5px;
            }

            .navbar-role i {
                font-size: 0.8rem;
            }

            .content {
                padding: 76px 12px 16px;
            }
        }

        /* ---------- Misc UI polish ---------- */
        .table-responsive {
            border-radius: 10px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.06);
            background: white;
            overflow: hidden;
            border: 1px solid #e2e8f0;
        }

        .btn-action {
            margin: 0 2px;
        }

        .modal-header-success {
            background-color: #28a745;
            color: white;
        }

        .modal-header-error {
            background-color: #dc3545;
            color: white;
        }

        .modal-header-info {
            background-color: #17a2b8;
            color: white;
        }

        .modal-header-warning {
            background-color: #ffc107;
            color: #212529;
        }

        .form-label {
            font-weight: 600;
        }

        .badge-status {
            padding: 8px 12px;
            border-radius: 20px;
            font-size: 14px;
        }

        .alert {
            border-radius: 10px;
            border: none;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        }
    </style>
</head>

<body>

    <!-- Top Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid px-0">
            <div class="d-flex align-items-center gap-2">
                <!-- Mobile/Tablet Sidebar Toggle -->
                <button class="sidebar-toggler d-lg-none" type="button" id="sidebarToggleBtn"
                    aria-label="Toggle sidebar">
                    <i class="bi bi-list"></i>
                </button>
                <span class="navbar-brand">
                    <i class="bi bi-box-seam"></i> Inventory Management
                </span>
            </div>

            <div class="d-flex align-items-center gap-2">
                <?php if ($this->session->userdata('user_logged_in')): ?>
                    <span class="navbar-role">
                        <i class="bi bi-person-badge"></i>
                        <?php echo htmlspecialchars($this->session->userdata('site_code_roll')); ?>
                    </span>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Backdrop for mobile/tablet sidebar -->
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <h4><i class="bi bi-box-seam"></i> <strong>Inventory</strong></h4>
            <p>Management System</p>
        </div>

        <nav class="nav flex-column">
            <a href="<?php echo base_url('dashboard'); ?>"
                class="nav-link <?php echo ($this->uri->segment(1) == 'dashboard') ? 'active' : ''; ?>">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>

            <?php
            // Site Code Management is Superadmin-only.
            $current_user_role = $this->session->userdata('site_code_roll');
            ?>
            <?php if ($current_user_role === 'Superadmin'): ?>
                <a href="<?php echo base_url('site_code'); ?>"
                    class="nav-link <?php echo ($this->uri->segment(1) == 'site_code' || $this->uri->segment(1) == 'site_code_controller') ? 'active' : ''; ?>">
                    <i class="bi bi-geo-alt"></i> Site
                </a>
            <?php endif; ?>

            <?php if ($this->session->userdata('site_code_roll') === 'Superadmin'): ?>
                <a href="<?php echo base_url('gst'); ?>"
                    class="nav-link <?php echo ($this->uri->segment(1) == 'gst') ? 'active' : ''; ?>">
                    <i class="bi bi-percent"></i> GST
                </a>
            <?php endif; ?>

            <?php if ($current_user_role === 'Superadmin'): ?>
                <a href="<?php echo base_url('colour'); ?>"
                    class="nav-link <?php echo ($this->uri->segment(1) == 'colour' || $this->uri->segment(1) == 'colour_controller') ? 'active' : ''; ?>">
                    <i class="bi bi-palette"></i> Colour
                </a>
            <?php endif; ?>

            <?php if ($current_user_role === 'Superadmin'): ?>
                <a href="<?php echo base_url('unit'); ?>"
                    class="nav-link <?php echo ($this->uri->segment(1) == 'unit' || $this->uri->segment(1) == 'unit_controller') ? 'active' : ''; ?>">
                    <i class="bi bi-rulers"></i> Unit
                </a>
            <?php endif; ?>

            <a href="<?php echo base_url('category'); ?>"
                class="nav-link <?php echo ($this->uri->segment(1) == 'category' || $this->uri->segment(1) == 'category_controller') ? 'active' : ''; ?>">
                <i class="bi bi-tags"></i> Category
            </a>


            <a href="<?php echo base_url('subcategory'); ?>"
                class="nav-link <?php echo ($this->uri->segment(1) == 'subcategory' || $this->uri->segment(1) == 'subcategory_controller') ? 'active' : ''; ?>">
                <i class="bi bi-diagram-3"></i> Sub Category
            </a>

            <a href="<?php echo base_url('customer'); ?>"
                class="nav-link <?php echo ($this->uri->segment(1) == 'customer' || $this->uri->segment(1) == 'customer_controller') ? 'active' : ''; ?>">
                <i class="bi bi-person-plus"></i> Customer
            </a>

            <a href="<?php echo base_url('product'); ?>"
                class="nav-link <?php echo ($this->uri->segment(1) == 'product' || $this->uri->segment(1) == 'product_controller') ? 'active' : ''; ?>">
                <i class="bi bi-box-seam"></i> Product Stock
            </a>

            <a href="<?php echo base_url('order'); ?>"
                class="nav-link <?php echo ($this->uri->segment(1) == 'order' || $this->uri->segment(1) == 'order_controller') ? 'active' : ''; ?>">
                <i class="bi bi-receipt"></i> Order Management
            </a>

            <a href="<?php echo base_url('user'); ?>"
                class="nav-link <?php echo ($this->uri->segment(1) == 'user' || $this->uri->segment(1) == 'user_controller') ? 'active' : ''; ?>">
                <i class="bi bi-people"></i> User
            </a>
        </nav>

        <?php if ($this->session->userdata('user_logged_in')): ?>
            <!-- Compact Logout in sidebar footer -->
            <div class="sidebar-footer">
                <a href="<?php echo base_url('logout'); ?>" class="sidebar-logout">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Main Content -->
    <div class="content">
        <div class="container-fluid">

            <?php if ($this->session->flashdata('success_msg')): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    <?php echo $this->session->flashdata('success_msg'); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if ($this->session->flashdata('error_msg')): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <?php echo $this->session->flashdata('error_msg'); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- NOTE: No duplicate <h2> title here — your view renders its own page header/card -->