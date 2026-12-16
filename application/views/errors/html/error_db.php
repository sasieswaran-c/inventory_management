<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Database Error</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f8f9fa; }
        .error-container { max-width: 800px; margin: 60px auto; padding: 20px; }
        .error-box { background: white; border: 1px solid #dee2e6; border-radius: 8px; box-shadow: 0 0 20px rgba(0,0,0,0.1); }
        .error-header { background: #dc3545; color: white; padding: 15px 20px; border-radius: 8px 8px 0 0; }
        .error-body { padding: 30px 20px; }
        .error-code { color: #dc3545; font-weight: bold; }
        .btn-retry { margin-right: 10px; }
    </style>
</head>
<body>
<div class="container">
    <div class="error-container">
        <div class="error-box">
            <div class="error-header">
                <h4 class="mb-0"><i class="bi bi-exclamation-triangle-fill me-2"></i>Database Connection Error</h4>
            </div>
            <div class="error-body">
                <p class="text-muted">Unable to connect to your database server using the provided settings.</p>
                
                <div class="alert alert-danger">
                    <strong>Database:</strong> inventory_management_db<br>
                    <strong>Host:</strong> localhost<br>
                    <strong>Username:</strong> root
                </div>

                <h5 class="text-dark mb-3">Possible causes:</h5>
                <ul class="list-unstyled text-muted">
                    <li><i class="bi bi-dash-circle text-danger me-2"></i> MySQL service is not running</li>
                    <li><i class="bi bi-dash-circle text-danger me-2"></i> Database <code>inventory_management_db</code> does not exist</li>
                    <li><i class="bi bi-dash-circle text-danger me-2"></i> Database credentials are incorrect</li>
                    <li><i class="bi bi-dash-circle text-danger me-2"></i> XAMPP MySQL module is not started</li>
                </ul>

                <h5 class="text-dark mb-3 mt-4">How to fix:</h5>
                <ol class="text-muted">
                    <li>Open <strong>XAMPP Control Panel</strong> and start <strong>MySQL</strong></li>
                    <li>Open <strong>phpMyAdmin</strong> (http://localhost/phpmyadmin)</li>
                    <li>Create a database named <strong>inventory_management_db</strong></li>
                    <li>Import the <strong>database_setup.sql</strong> file from the project root</li>
                    <li>Run <strong>setup_customer_table.php</strong> to create the customer table</li>
                    <li>Refresh this page</li>
                </ol>

                <div class="mt-4">
                    <a href="<?php echo base_url(); ?>" class="btn btn-primary btn-retry"><i class="bi bi-arrow-clockwise me-2"></i>Retry</a>
                    <a href="http://localhost/phpmyadmin" class="btn btn-outline-secondary" target="_blank"><i class="bi bi-database me-2"></i>Open phpMyAdmin</a>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>