<!-- ============ PAGE HEADER ============ -->
<div class="user-header mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center">
        <div>
            <h2 class="fw-bold text-dark mb-1"><i class="bi bi-people-fill me-2 text-primary"></i>User Management</h2>
            <p class="text-muted mb-0">Manage system users, assign site codes and roles.</p>
        </div>
        <?php if (isset($user_role) && $user_role === 'Superadmin'): ?>
            <button type="button" class="btn btn-sm" data-bs-toggle="modal" style="background: linear-gradient(180deg, #08275a 0%); color: white;" data-bs-target="#addUserModal">
                <i class="bi bi-plus-lg me-2"></i>Add User
            </button>
        <?php endif; ?>
    </div>
</div>

<!-- ============ SEARCH & FILTER ============ -->
<div class="card bg-white shadow-sm border-0 mb-4">
    <div class="card-body p-3">
        <div class="row g-2 align-items-center">
            <!-- Search box -->
            <div class="col-lg-5 col-md-12">
                <div class="d-flex align-items-center bg-light rounded px-3 py-2">
                    <i class="bi bi-search text-muted me-2"></i>
                    <input type="text" id="searchUser" class="form-control form-control-sm border-0 bg-transparent ps-0"
                        placeholder="Search users by name or site code...">
                </div>
            </div>

            <!-- Site code filter (Superadmin only) -->
            <?php if (isset($user_role) && $user_role === 'Superadmin'): ?>
                <div class="col-lg-3 col-md-6">
                    <select id="filterSiteCode" class="form-select form-select-sm">
                        <option value="">All Site Codes</option>
                        <?php if (!empty($all_site_codes)): ?>
                            <?php foreach ($all_site_codes as $code): ?>
                                <?php $code_val = is_array($code) ? ($code['site_code'] ?? '') : ($code->site_code ?? ''); ?>
                                <option value="<?php echo htmlspecialchars($code_val); ?>">
                                    <?php echo htmlspecialchars($code_val); ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
            <?php endif; ?>

            <!-- Role filter (Superadmin only) -->
            <?php if (isset($user_role) && $user_role === 'Superadmin'): ?>
                <div class="col-lg-3 col-md-6">
                    <select id="filterRole" class="form-select form-select-sm">
                        <option value="">All Roles</option>
                        <option value="Superadmin">Superadmin</option>
                        <option value="Admin">Admin</option>
                    </select>
                </div>
            <?php endif; ?>

            <!-- Reset button -->
            <div class="col-lg-1 col-md-12 text-lg-end text-center">
                <button type="button" id="btnResetUserFilters" class="btn btn-outline-secondary btn-sm w-100">
                    <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ============ DATA TABLE ============ -->
<div class="card bg-white shadow-sm border-0">
    <div class="card-header bg-transparent border-0 py-3 px-4 d-flex justify-content-between align-items-center">
        <span class="text-dark fw-semibold"><i class="bi bi-table me-2 text-muted"></i>User Records</span>
        <span class="badge bg-primary text-white" id="userTableCount">0</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="userTable">
                <thead class="table-light">
                    <tr>
                        <th class="fw-semibold text-dark">User Name</th>
                        <th class="fw-semibold text-dark">Site Code</th>
                        <th class="fw-semibold text-dark">Site Code Role</th>
                        <th class="fw-semibold text-dark text-end">Actions</th>
                    </tr>
                </thead>
                <tbody id="userTableBody">
                    <?php if (!empty($users)): ?>
                        <?php foreach ($users as $u): ?>
                            <?php
                            $attr_search = strtolower(trim(
                                ($u->user_name ?? '') . ' ' .
                                ($u->site_code ?? '')
                            ));
                            ?>
                            <tr class="user-row" data-status="<?php echo htmlspecialchars($u->user_deleted); ?>"
                                data-site-code="<?php echo htmlspecialchars($u->site_code ?? 'N/A'); ?>"
                                data-role="<?php echo htmlspecialchars($u->site_code_roll ?? ''); ?>"
                                data-search="<?php echo htmlspecialchars($attr_search); ?>">
                                <td>
                                    <div class="d-flex align-items-center">
                                        <span class="avatar-circle me-2">
                                            <?php echo strtoupper(substr($u->user_name, 0, 1)); ?>
                                        </span>
                                        <span class="fw-medium text-dark">
                                            <?php echo htmlspecialchars($u->user_name); ?>
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border fw-medium">
                                        <?php echo htmlspecialchars($u->site_code ?? 'N/A'); ?>
                                    </span>
                                </td>
                                <td>
                                    <span
                                        class="badge bg-<?php echo ($u->site_code_roll == 'Superadmin') ? 'danger' : 'primary'; ?> badge-role">
                                        <i
                                            class="bi bi-<?php echo ($u->site_code_roll == 'Superadmin') ? 'person-star' : 'person'; ?> me-1"></i>
                                        <?php echo htmlspecialchars($u->site_code_roll ?? 'N/A'); ?>
                                    </span>
                                </td>
                                <td class="text-end">
                                    <?php
                                    // Everyone can View + Edit; only Superadmin can Delete.
                                    $is_super = (isset($user_role) && $user_role === 'Superadmin');
                                    ?>
                                    <button type="button" class="btn btn-outline-primary btn-sm btn-action me-1"
                                        onclick="openViewUserModal(<?php echo (int) $u->user_id; ?>)" title="View Details">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <button type="button" class="btn btn-outline-warning btn-sm btn-action me-1"
                                        onclick="openEditUserModal(<?php echo (int) $u->user_id; ?>)" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <?php if ($is_super): ?>
                                        <button type="button" class="btn btn-outline-danger btn-sm btn-action"
                                            onclick="openDeleteUserModal(<?php echo (int) $u->user_id; ?>)" title="Delete">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr class="empty-row">
                            <td colspan="4" class="text-center py-5">
                                <div class="empty-state">
                                    <i class="bi bi-inbox fs-1 text-muted mb-3"></i>
                                    <h5 class="text-muted fw-medium">No users found</h5>
                                    <p class="text-muted small">
                                        <?php echo (isset($user_role) && $user_role === 'Superadmin')
                                            ? 'Get started by adding your first user.'
                                            : 'No users are assigned to your site.'; ?>
                                    </p>
                                    <?php if (isset($user_role) && $user_role === 'Superadmin'): ?>
                                        <button type="button" class="btn btn-primary mt-3" data-bs-toggle="modal"
                                            data-bs-target="#addUserModal">
                                            <i class="bi bi-plus-lg me-2"></i>Add User
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ============ ADD USER MODAL ============ -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-gradient-to-r from-primary to-indigo text-white border-0 pb-3">
                <h5 class="modal-title fw-bold"><i class="bi bi-person-plus me-2"></i>Add User</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form id="addUserForm" method="post" action="<?php echo base_url('user/add'); ?>" autocomplete="off"
                onsubmit="return submitAddUser(event)">
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">User Name <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-lg" name="user_name" id="add_user_name"
                                maxlength="255" placeholder="e.g. john.doe" required>
                            <div class="form-text text-muted">Enter a unique user name</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Password <span
                                    class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="password" class="form-control form-control-lg" name="user_password"
                                    id="add_user_password" maxlength="255" placeholder="Enter password" required>
                                <button type="button" class="btn btn-outline-secondary"
                                    onclick="togglePasswordVisibility('add_user_password', this)" tabindex="-1">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Site Code <span
                                    class="text-danger">*</span></label>
                            <select class="form-select form-control-lg" name="site_code" id="add_site_code" required
                                onchange="getSiteCodeRole('add')">
                                <option value="">Select Site Code</option>
                                <?php if (!empty($available_codes)): ?>
                                    <?php foreach ($available_codes as $code): ?>
                                        <?php $code_val = is_array($code) ? ($code['site_code'] ?? '') : ($code->site_code ?? ''); ?>
                                        <option value="<?php echo htmlspecialchars($code_val); ?>">
                                            <?php echo htmlspecialchars($code_val); ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                            <div class="form-text text-muted">Only available &amp; unassigned site codes are listed
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Site Code Role</label>
                            <input type="text" class="form-control form-control-lg bg-light" id="add_site_code_role"
                                readonly placeholder="Auto-filled">
                            <div class="form-text text-muted">Auto-filled from the selected site code</div>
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

<!-- ============ EDIT USER MODAL ============ -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-gradient-to-r from-warning to-orange text-white border-0 pb-3">
                <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Edit User</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form id="editUserForm" method="post" action="#" autocomplete="off" onsubmit="return submitEditUser(event)">
                <div class="modal-body p-4">
                    <input type="hidden" name="user_id" id="edit_user_id">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">User Name <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-lg" name="user_name" id="edit_user_name"
                                maxlength="255" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Password
                                <small class="text-muted">(leave blank to keep current)</small>
                            </label>
                            <div class="input-group">
                                <input type="password" class="form-control form-control-lg" name="user_password"
                                    id="edit_user_password" maxlength="255" placeholder="New password">
                                <button type="button" class="btn btn-outline-secondary"
                                    onclick="togglePasswordVisibility('edit_user_password', this)" tabindex="-1">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Site Code <span
                                    class="text-danger">*</span></label>
                            <select class="form-select form-control-lg" name="site_code" id="edit_site_code" required
                                onchange="getSiteCodeRole('edit')">
                                <option value="">Select Site Code</option>
                                <?php if (!empty($all_site_codes)): ?>
                                    <?php foreach ($all_site_codes as $code): ?>
                                        <?php $code_val = is_array($code) ? ($code['site_code'] ?? '') : ($code->site_code ?? ''); ?>
                                        <option value="<?php echo htmlspecialchars($code_val); ?>">
                                            <?php echo htmlspecialchars($code_val); ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Site Code Role</label>
                            <input type="text" class="form-control form-control-lg bg-light" id="edit_site_code_role"
                                readonly>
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

<!-- ============ VIEW USER MODAL ============ -->
<div class="modal fade" id="viewUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-gradient-to-r from-success to-green text-white border-0 pb-3">
                <h5 class="modal-title fw-bold"><i class="bi bi-info-circle me-2"></i>User Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="detail-card p-3 bg-light rounded-3 border-0">
                            <label class="form-label fw-semibold text-muted small text-uppercase">User Name</label>
                            <p class="fw-bold text-dark mb-0" id="view_user_name"></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="detail-card p-3 bg-light rounded-3 border-0">
                            <label class="form-label fw-semibold text-muted small text-uppercase">Site Code</label>
                            <p class="fw-bold text-dark mb-0" id="view_site_code"></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="detail-card p-3 bg-light rounded-3 border-0">
                            <label class="form-label fw-semibold text-muted small text-uppercase">Site Code Role</label>
                            <p class="fw-bold text-dark mb-0" id="view_site_code_role"></p>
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

<!-- ============ CONFIRM DELETE USER MODAL ============ -->
<div class="modal fade" id="confirmDeleteUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-body text-center p-4">
                <div class="bg-danger bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                    style="width: 80px; height: 80px;">
                    <i class="bi bi-exclamation-triangle-fill text-danger fs-1"></i>
                </div>
                <h5 class="fw-bold text-dark mb-2">Confirm Delete</h5>
                <p class="text-muted mb-4">Are you sure you want to delete this user? This action cannot be undone.</p>
                <div class="d-flex gap-2 justify-content-center">
                    <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger px-4" id="btnConfirmDeleteUser"
                        onclick="confirmDeleteUserNow()">Delete</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ============ MESSAGE MODAL ============ -->
<div class="modal fade" id="messageModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header pb-3" id="messageModalHeader">
                <h5 class="modal-title fw-bold" id="messageModalTitle">Message</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <p class="mb-0" id="messageModalBody"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary px-4" id="messageModalOkBtn"
                    data-bs-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>

<script>
    var USER_BASE_URL = '<?php echo rtrim(base_url(), "/") . "/"; ?>';
    var USER_ROLE = '<?php echo isset($user_role) ? $user_role : ""; ?>';

    function showUserBootstrapModal(id) {
        var el = document.getElementById(id);
        if (!el) { console.error('Modal not found:', id); return; }
        if (typeof bootstrap === 'undefined' || !bootstrap.Modal) {
            console.error('Bootstrap JS not loaded — cannot show modal:', id); return;
        }
        try { bootstrap.Modal.getOrCreateInstance(el).show(); }
        catch (err) { console.error('showUserBootstrapModal error:', err); }
    }

    function hideUserBootstrapModal(id) {
        var el = document.getElementById(id);
        if (!el) return;
        if (typeof bootstrap === 'undefined' || !bootstrap.Modal) return;
        try { var inst = bootstrap.Modal.getInstance(el); if (inst) inst.hide(); }
        catch (err) { console.error('hideUserBootstrapModal error:', err); }
    }

    var _userMessageRedirectUrl = null;

    window.showUserMessage = function (type, title, message, redirectUrl) {
        _userMessageRedirectUrl = redirectUrl || null;
        var header = document.getElementById('messageModalHeader');
        var ttlEl = document.getElementById('messageModalTitle');
        var bodyEl = document.getElementById('messageModalBody');
        var okBtn = document.getElementById('messageModalOkBtn');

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
        showUserBootstrapModal('messageModal');
    };

    window.showMessageModal = window.showUserMessage;

    document.addEventListener('DOMContentLoaded', function () {
        var modalEl = document.getElementById('messageModal');
        if (!modalEl) return;
        modalEl.addEventListener('hidden.bs.modal', function () {
            if (_userMessageRedirectUrl) {
                var url = _userMessageRedirectUrl;
                _userMessageRedirectUrl = null;
                window.location.replace(url);
            }
        });
    });

    function togglePasswordVisibility(inputId, btn) {
        var input = document.getElementById(inputId);
        if (!input) return;
        var isHidden = (input.type === 'password');
        input.type = isHidden ? 'text' : 'password';
        var icon = btn.querySelector('i');
        if (icon) {
            icon.classList.toggle('bi-eye', !isHidden);
            icon.classList.toggle('bi-eye-slash', isHidden);
        }
        try { input.focus(); } catch (err) { }
    }

    function forceHideUserPassword(inputId) {
        var input = document.getElementById(inputId);
        if (input) input.type = 'password';
        var group = input ? input.closest('.input-group') : null;
        if (group) {
            var btn = group.querySelector('button[onclick*="togglePasswordVisibility"]');
            if (btn) {
                var icon = btn.querySelector('i');
                if (icon) { icon.classList.remove('bi-eye-slash'); icon.classList.add('bi-eye'); }
            }
        }
    }

    function openViewUserModal(id) {
        if (!id) { showUserMessage('error', 'Error', 'Invalid user ID'); return; }
        $.ajax({
            url: USER_BASE_URL + 'user/view/' + id,
            type: 'GET', dataType: 'json', cache: false
        }).done(function (res) {
            if (res && res.status === 'success' && res.data) {
                var d = res.data;
                $('#view_user_name').text(d.user_name || '');
                $('#view_site_code').text(d.site_code || 'N/A');
                $('#view_site_code_role').text(d.site_code_roll || 'N/A');
                showUserBootstrapModal('viewUserModal');
            } else {
                showUserMessage('error', 'Error', (res && res.message) ? res.message : 'Unable to fetch details');
            }
        }).fail(function (xhr) {
            console.error('View user AJAX failed:', xhr.status, xhr.responseText);
            showUserMessage('error', 'Error', 'Server error ' + xhr.status + ' while fetching user.');
        });
    }

    function openEditUserModal(id) {
        if (!id) { showUserMessage('error', 'Error', 'Invalid user ID'); return; }
        $.ajax({
            url: USER_BASE_URL + 'user/view/' + id,
            type: 'GET', dataType: 'json', cache: false
        }).done(function (res) {
            if (res && res.status === 'success' && res.data) {
                var d = res.data;
                $('#edit_user_id').val(d.user_id);
                $('#edit_user_name').val(d.user_name);
                $('#edit_user_password').val('');
                forceHideUserPassword('edit_user_password');

                var currentCode = d.site_code || '';
                var $select = $('#edit_site_code');
                if (currentCode !== '' && $select.find("option[value='" + currentCode + "']").length === 0) {
                    $select.append(new Option(currentCode, currentCode, true, true));
                }
                $select.val(currentCode);
                $('#edit_site_code_role').val(d.site_code_roll || '');
                showUserBootstrapModal('editUserModal');
            } else {
                showUserMessage('error', 'Error', (res && res.message) ? res.message : 'Unable to fetch details');
            }
        }).fail(function (xhr) {
            console.error('Edit user load AJAX failed:', xhr.status, xhr.responseText);
            showUserMessage('error', 'Error', 'Server error ' + xhr.status + ' while loading user.');
        });
    }

    var _userDeleteId = null;

    function openDeleteUserModal(id) {
        if (USER_ROLE !== 'Superadmin') {
            showUserMessage('error', 'Access Denied', 'Only Superadmin can delete users.');
            return;
        }
        if (!id) { showUserMessage('error', 'Error', 'Invalid user ID'); return; }
        _userDeleteId = id;
        showUserBootstrapModal('confirmDeleteUserModal');
    }

    function confirmDeleteUserNow() {
        if (!_userDeleteId) { showUserMessage('error', 'Error', 'No user selected for deletion.'); return; }
        var id = _userDeleteId;
        try { hideUserBootstrapModal('confirmDeleteUserModal'); } catch (e) { }

        $.ajax({
            url: USER_BASE_URL + 'user/delete/' + encodeURIComponent(id),
            type: 'POST', dataType: 'json', cache: false
        }).done(function (res) {
            if (res && res.status === 'success') {
                _userDeleteId = null;
                showUserMessage('success', 'Deleted', res.message || 'User deleted successfully.', USER_BASE_URL + 'user');
            } else {
                showUserMessage('error', 'Delete Failed', (res && res.message) ? res.message : 'Failed to delete user.');
            }
        }).fail(function (xhr) {
            console.error('Delete user AJAX failed:', xhr.status, xhr.responseText);
            showUserMessage('error', 'Error', 'Server error ' + xhr.status + ' while deleting user.');
        });
    }

    function submitAddUser(e) {
        if (e) e.preventDefault();
        $.ajax({
            url: USER_BASE_URL + 'user/add',
            type: 'POST', data: $('#addUserForm').serialize(), dataType: 'json', cache: false
        }).done(function (res) {
            if (res && res.status === 'success') {
                hideUserBootstrapModal('addUserModal');
                $('#addUserForm')[0].reset();
                $('#add_site_code_role').val('');
                forceHideUserPassword('add_user_password');
                showUserMessage('success', 'Success', res.message, USER_BASE_URL + 'user');
            } else {
                showUserMessage('error', 'Error', (res && res.message) ? res.message : 'Failed to add user');
            }
        }).fail(function (xhr) {
            console.error('Add user AJAX failed:', xhr.status, xhr.responseText);
            showUserMessage('error', 'Error', 'Server error ' + xhr.status + ' while adding user.');
        });
        return false;
    }

    function submitEditUser(e) {
        if (e) e.preventDefault();
        var id = $('#edit_user_id').val();
        if (!id) { showUserMessage('error', 'Error', 'Missing user ID'); return false; }
        $.ajax({
            url: USER_BASE_URL + 'user/edit/' + encodeURIComponent(id),
            type: 'POST', data: $('#editUserForm').serialize(), dataType: 'json', cache: false
        }).done(function (res) {
            if (res && res.status === 'success') {
                hideUserBootstrapModal('editUserModal');
                showUserMessage('success', 'Success', res.message, USER_BASE_URL + 'user');
            } else {
                showUserMessage('error', 'Error', (res && res.message) ? res.message : 'Failed to update user');
            }
        }).fail(function (xhr) {
            console.error('Edit user AJAX failed:', xhr.status, xhr.responseText);
            showUserMessage('error', 'Error', 'Server error ' + xhr.status + ' while updating user.');
        });
        return false;
    }

    function getSiteCodeRole(type) {
        var siteCode = (type === 'add') ? $('#add_site_code').val() : $('#edit_site_code').val();
        var target = (type === 'add') ? '#add_site_code_role' : '#edit_site_code_role';
        if (!siteCode) { $(target).val(''); return; }
        $.ajax({
            url: USER_BASE_URL + 'user/get_site_code_role/' + encodeURIComponent(siteCode),
            type: 'GET', dataType: 'json', cache: false
        }).done(function (res) {
            $(target).val((res && res.status === 'success') ? (res.site_code_roll || '') : '');
        }).fail(function () { $(target).val(''); });
    }

    /* =========================================================
       UNIFIED FILTER + SEARCH
       Works for both Admin (only search box) and Superadmin
       (search + site code + role). Each row carries data-search,
       data-site-code and data-role. The handlers no longer fight
       each other: a single function evaluates all active filters.
       ========================================================= */
    function applyUserFilters() {
        var search = (($('#searchUser').val() || '').toString()).toLowerCase().trim();
        var siteCode = ($('#filterSiteCode').length ? ($('#filterSiteCode').val() || '') : '').toString().trim();
        var role = ($('#filterRole').length ? ($('#filterRole').val() || '') : '').toString().trim();

        var visibleCount = 0;

        $('#userTableBody tr.user-row').each(function () {
            var $row = $(this);

            var rowSearch = ($row.attr('data-search') || '').toLowerCase();
            var rowSiteCode = ($row.attr('data-site-code') || '').toString();
            var rowRole = ($row.attr('data-role') || '').toString();

            var matchSearch = !search || rowSearch.indexOf(search) > -1;
            var matchSiteCode = !siteCode || rowSiteCode === siteCode;
            var matchRole = !role || rowRole === role;

            var show = matchSearch && matchSiteCode && matchRole;
            $row.toggle(show);
            if (show) { visibleCount++; }
        });

        // Update count badge
        $('#userTableCount').text(visibleCount + ' record' + (visibleCount !== 1 ? 's' : ''));

        // Show / hide empty / no-result rows
        var $emptyRow = $('#userTableBody tr.empty-row');
        var $noResultRow = $('#userTableBody tr.no-result-row');

        if (visibleCount === 0) {
            if ($emptyRow.length) { $emptyRow.hide(); }
            if (!$noResultRow.length) {
                $('#userTableBody').append(
                    '<tr class="no-result-row"><td colspan="4" class="text-center py-4">' +
                    '<i class="bi bi-funnel text-muted me-2"></i>' +
                    '<span class="text-muted">No users match your search or filters.</span>' +
                    '</td></tr>'
                );
            }
        } else {
            if ($noResultRow.length) { $noResultRow.remove(); }
            if ($emptyRow.length) { $emptyRow.show(); }
        }
    }

    function resetUserFilters() {
        $('#searchUser').val('');
        if ($('#filterSiteCode').length) { $('#filterSiteCode').val(''); }
        if ($('#filterRole').length) { $('#filterRole').val(''); }
        applyUserFilters();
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
    function initUserFilters() {
        // Initial count + row visibility
        applyUserFilters();

        // Live events (off + on guards against any double-binding)
        $('#searchUser').off('keyup input').on('keyup input', applyUserFilters);
        $('#filterSiteCode').off('change').on('change', applyUserFilters);
        $('#filterRole').off('change').on('change', applyUserFilters);
        $('#btnResetUserFilters').off('click').on('click', resetUserFilters);
    }

    (function waitForJQuery() {
        if (typeof window.jQuery === 'undefined') {
            setTimeout(waitForJQuery, 30);
            return;
        }
        // jQuery is available — run init on DOM-ready (fires
        // immediately if the DOM is already ready).
        jQuery(function () { initUserFilters(); });
    })();
</script>

<style>
    .user-header {
        background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
        border-radius: 12px;
        padding: 1rem 1.5rem;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        border: 1px solid #e9ecef;
    }

    .user-header h2 {
        font-size: 1.3rem;
        letter-spacing: -0.3px;
    }

    .user-header p {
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

    .badge-role {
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
        .user-header {
            flex-direction: column;
            gap: 0.75rem;
            text-align: center;
        }

        .user-header h2 {
            font-size: 1.15rem;
        }

        .user-header .btn {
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
