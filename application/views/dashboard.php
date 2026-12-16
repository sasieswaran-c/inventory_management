<div class="row">
    <div class="col-md-4">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h5><i class="bi bi-barcode"></i> Site Codes</h5>
                <p class="display-4"><?php echo isset($site_code_count) ? $site_code_count : '0'; ?></p>
                <a href="<?php echo base_url('site_code'); ?>" class="text-white text-decoration-none">Manage Site Codes →</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h5><i class="bi bi-people"></i> Users</h5>
                <p class="display-4"><?php echo isset($user_count) ? $user_count : '0'; ?></p>
                <a href="<?php echo base_url('user'); ?>" class="text-white text-decoration-none">Manage Users →</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-info text-white">
            <div class="card-body">
                <h5><i class="bi bi-shield-check"></i> System Status</h5>
                <p class="display-4">Online</p>
                <a href="#" class="text-white text-decoration-none">System Monitor →</a>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-speedometer2"></i> Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <a href="<?php echo base_url('site_code'); ?>" class="btn btn-outline-primary w-100">
                            <i class="bi bi-barcode"></i> Site Code Management
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="<?php echo base_url('user'); ?>" class="btn btn-outline-success w-100">
                            <i class="bi bi-people"></i> User Management
                        </a>
                    </div>
                    <div class="col-md-3">
                        <button class="btn btn-outline-info w-100" onclick="showMessageModal('info', 'Information', 'Welcome to Inventory Management System. Use the sidebar to navigate between modules.')">
                            <i class="bi bi-info-circle"></i> About System
                        </button>
                    </div>
                    <div class="col-md-3">
                        <button class="btn btn-outline-secondary w-100">
                            <i class="bi bi-gear"></i> Settings
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>