</div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Show message modal (replaces JavaScript alert)
        function showMessageModal(type, title, message, redirectUrl = null) {
            var headerClass, iconClass, btnClass;
            
            if (type === 'success') {
                headerClass = 'modal-header-success';
                iconClass = 'bi-check-circle-fill';
                btnClass = 'btn-success';
            } else if (type === 'error') {
                headerClass = 'modal-header-error';
                iconClass = 'bi-exclamation-triangle-fill';
                btnClass = 'btn-danger';
            } else if (type === 'info') {
                headerClass = 'modal-header-info';
                iconClass = 'bi-info-circle-fill';
                btnClass = 'btn-info';
            } else {
                headerClass = 'modal-header-warning';
                iconClass = 'bi-exclamation-circle-fill';
                btnClass = 'btn-warning';
            }

            var modalHtml = '<div class="modal fade" id="messageModal" tabindex="-1" aria-hidden="true">' +
                '<div class="modal-dialog modal-dialog-centered">' +
                '<div class="modal-content">' +
                '<div class="modal-header ' + headerClass + '">' +
                '<h5 class="modal-title" id="messageModalTitle"><i class="bi ' + iconClass + ' me-2"></i>' + title + '</h5>' +
                '<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>' +
                '</div>' +
                '<div class="modal-body">' +
                '<p>' + message + '</p>' +
                '</div>' +
                '<div class="modal-footer">' +
                '<button type="button" class="btn ' + btnClass + '" data-bs-dismiss="modal"' + (redirectUrl ? ' onclick="window.location.href=\'' + redirectUrl + '\'"' : '') + '>OK</button>' +
                '</div>' +
                '</div>' +
                '</div>' +
                '</div>';

            // Remove existing modal if any
            $('#messageModal').remove();
            $('body').append(modalHtml);
            var messageModal = new bootstrap.Modal(document.getElementById('messageModal'));
            messageModal.show();
        }

        // AJAX CSRF token setup
        $.ajaxSetup({
            data: {<?php echo $this->security->get_csrf_token_name(); ?>: '<?php echo $this->security->get_csrf_hash(); ?>'}
        });
    </script>
    <?php $ci_page = $this->uri->segment(1); ?>
    <?php if ($ci_page == 'site_code' || $ci_page == 'site_code_controller'): ?>
    <script src="<?php echo base_url('assets/js/site_code.js'); ?>"></script>
    <?php elseif ($ci_page == 'user' || $ci_page == 'user_controller'): ?>
    <script src="<?php echo base_url('assets/js/user.js'); ?>"></script>
    <?php endif; ?>
</body>
</html>