<div class="row">
    <div class="col-md-4">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h5><i class="bi bi-barcode"></i> Total Site Codes</h5>
                <p class="display-4"><?php echo isset($site_code_count) ? $site_code_count : '0'; ?></p>
                <a href="<?php echo base_url('site_code'); ?>" class="text-white text-decoration-none">Manage All Site Codes →</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h5><i class="bi bi-people"></i> Total Users</h5>
                <p class="display-4"><?php echo isset($user_count) ? $user_count : '0'; ?></p>
                <a href="<?php echo base_url('user'); ?>" class="text-white text-decoration-none">Manage All Users →</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-info text-white">
            <div class="card-body">
                <h5><i class="bi bi-shield-check"></i> System Status</h5>
                <p class="display-4">Online</p>
            </div>
        </div>
    </div>
</div>
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-people"></i> All Admin Users</h5>
                <a href="<?php echo base_url('user'); ?>" class="btn btn-sm btn-primary">Manage Users</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle" id="superAdminUserTable">
                        <thead class="table-light">
                            <tr>
                                <th>User Name</th>
                                <th>Site Code</th>
                                <th>Role</th>
                                <th>Created</th>
                                <th>Status</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($all_users)): ?>
                                <?php foreach ($all_users as $u): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($u->user_name); ?></td>
                                        <td><?php echo htmlspecialchars($u->site_code ?? 'N/A'); ?></td>
                                        <td>
                                            <span class="badge bg-<?php echo $u->site_code_roll == 'Superadmin' ? 'danger' : 'info'; ?>">
                                                <?php echo htmlspecialchars($u->site_code_roll); ?>
                                            </span>
                                        </td>
                                        <td><?php echo htmlspecialchars($u->user_created); ?></td>
                                        <td>
                                            <span class="badge bg-<?php echo $u->user_deleted == 'Not_Deleted' ? 'success' : 'secondary'; ?>">
                                                <?php echo ucfirst(str_replace('_', ' ', $u->user_deleted)); ?>
                                            </span>
                                        </td>
                                        <td class="text-end">
                                            <button type="button" class="btn btn-info btn-sm btn-action"
                                                onclick="openViewUserModal(this)"
                                                data-id="<?php echo (int)$u->user_id; ?>"
                                                data-name="<?php echo htmlspecialchars($u->user_name); ?>"
                                                data-code="<?php echo htmlspecialchars($u->site_code ?? ''); ?>"
                                                data-roll="<?php echo htmlspecialchars($u->site_code_roll ?? ''); ?>"
                                                data-created="<?php echo htmlspecialchars($u->user_created); ?>"
                                                data-deleted="<?php echo htmlspecialchars($u->user_deleted); ?>"
                                                title="View">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4">No users found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- View User Modal -->
<div class="modal fade" id="viewUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modal-header-success">
                <h5 class="modal-title"><i class="bi bi-eye"></i> User Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <table class="table table-borderless">
                    <tr><th width="30%" style="font-weight:600;">User ID</th><td id="view_user_id"></td></tr>
                    <tr><th width="30%" style="font-weight:600;">User Name</th><td id="view_user_name"></td></tr>
                    <tr><th width="30%" style="font-weight:600;">Site Code</th><td id="view_site_code"></td></tr>
                    <tr><th width="30%" style="font-weight:600;">Site Code Role</th><td id="view_site_code_role"></td></tr>
                    <tr><th width="30%" style="font-weight:600;">Created Date</th><td id="view_user_created"></td></tr>
                    <tr><th width="30%" style="font-weight:600;">Deleted Status</th><td id="view_user_deleted"></td></tr>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
    function openViewUserModal(btn) {
        var d = btn.dataset;
        $('#view_user_id').text(d.id || '');
        $('#view_user_name').text(d.name || '');
        $('#view_site_code').text(d.code || 'N/A');
        $('#view_site_code_role').text(d.roll || 'N/A');
        $('#view_user_created').text(d.created || '');
        $('#view_user_deleted').text(d.deleted || '');
        var modal = new bootstrap.Modal(document.getElementById('viewUserModal'));
        modal.show();
    }
</script>