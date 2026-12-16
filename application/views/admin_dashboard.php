<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-person"></i> Your Profile</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($current_user)): ?>
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr><th style="font-weight:600;">User Name</th><td><?php echo htmlspecialchars($current_user->user_name); ?></td></tr>
                                <tr><th style="font-weight:600;">Site Code</th><td><?php echo htmlspecialchars($current_user->site_code ?? 'N/A'); ?></td></tr>
                                <tr><th style="font-weight:600;">Role</th><td><?php echo htmlspecialchars($current_user->site_code_roll ?? 'N/A'); ?></td></tr>
                                <tr><th style="font-weight:600;">Created</th><td><?php echo htmlspecialchars($current_user->user_created); ?></td></tr>
                                <tr><th style="font-weight:600;">Status</th><td><span class="badge bg-<?php echo $current_user->user_deleted == 'Not_Deleted' ? 'success' : 'secondary'; ?>"><?php echo ucfirst(str_replace('_', ' ', $current_user->user_deleted)); ?></span></td></tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <div class="alert alert-info">
                                <i class="bi bi-info-circle"></i> You are logged in as an Admin. You can only view your own profile details. To manage all users, please log in as Super Admin.
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="alert alert-warning">Unable to load your profile details.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>