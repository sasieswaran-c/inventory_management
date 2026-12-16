<?php
// Set timezone to Asia/Kolkata (IST) so the navbar clock and any date()
// call below show correct local time.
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
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }

        .sidebar {
            min-height: 100vh;
            background-color: #2c3e50;
            color: white;
            padding-top: 20px;
            position: fixed;
            width: 250px;
            z-index: 1000;
        }

        .sidebar a {
            color: #ecf0f1;
            padding: 15px 20px;
            display: block;
            text-decoration: none;
            transition: all 0.3s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background-color: #34495e;
            color: white;
            border-left: 4px solid #3498db;
        }

        .sidebar a i {
            margin-right: 10px;
            width: 20px;
        }

        .content {
            margin-left: 250px;
            padding: 20px;
        }

        .navbar {
            background-color: white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            padding: 15px 20px;
            position: fixed;
            top: 0;
            left: 250px;
            right: 0;
            z-index: 999;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
            }

            .content {
                margin-left: 0;
            }

            .navbar {
                left: 0;
            }
        }

        .table-responsive {
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            background: white;
            overflow: hidden;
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
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <span class="navbar-brand fw-bold">
                <i class="bi bi-box-seam"></i> Inventory Management
            </span>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarToggle">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="d-flex align-items-center">
                <span class="text-muted me-3"><i class="bi bi-clock"></i> <?php echo date('d-m-Y h:i:s'); ?></span>
                <?php if ($this->session->userdata('user_logged_in')): ?>
                    <div class="d-flex align-items-center text-end me-3">
                        <div class="me-2">
                            <small class="text-muted d-block;" style="display: none;"><?php echo htmlspecialchars($this->session->userdata('user_name')); ?></small>
                            <small class="text-muted d-block"><?php echo htmlspecialchars($this->session->userdata('site_code_roll')); ?></small>
                        </div>
                        <a href="<?php echo base_url('logout'); ?>" class="btn btn-sm btn-outline-danger">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="sidebar" id="sidebar">
        <div class="text-center mb-4">
            <h4><i class="bi bi-box-seam"></i> <strong>Inventory</strong></h4>
            <p class="small text-muted">Management System</p>
        </div>
        <nav class="nav flex-column">
            <a href="<?php echo base_url('dashboard'); ?>"
                class="nav-link <?php echo ($this->uri->segment(1) == 'dashboard') ? 'active' : ''; ?>">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a href="<?php echo base_url('site_code'); ?>"
                class="nav-link <?php echo ($this->uri->segment(1) == 'site_code' || $this->uri->segment(1) == 'site_code_controller') ? 'active' : ''; ?>">
                <i class="bi bi-barcode"></i> Site Code Management
            </a>
            <a href="<?php echo base_url('user'); ?>"
                class="nav-link <?php echo ($this->uri->segment(1) == 'user' || $this->uri->segment(1) == 'user_controller') ? 'active' : ''; ?>">
                <i class="bi bi-people"></i> User Management
            </a>
            <a href="<?php echo base_url('customer'); ?>"
                class="nav-link <?php echo ($this->uri->segment(1) == 'customer' || $this->uri->segment(1) == 'customer_controller') ? 'active' : ''; ?>">
                <i class="bi bi-person-plus"></i> Customer Management
            </a>
        </nav>
    </div>

    <div class="content">
        <div class="container-fluid">
            <h2 class="mb-4">
                <i class="bi bi-card-heading"></i> <?php echo isset($title) ? $title : 'Dashboard'; ?>
            </h2>
            <?php if ($this->session->flashdata('success_msg')): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <?php echo $this->session->flashdata('success_msg'); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php if ($this->session->flashdata('error_msg')): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <?php echo $this->session->flashdata('error_msg'); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>