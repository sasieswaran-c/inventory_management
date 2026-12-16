<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center vh-100">
    <div class="card p-4" style="width: 350px;">
        <h3 class="card-title text-center mb-3">Login</h3>
        <?php if ($this->session->flashdata('error_msg')): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <p><?php echo $this->session->flashdata('error_msg'); ?></p>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if ($this->session->flashdata('success_msg')): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <p><?php echo $this->session->flashdata('success_msg'); ?></p>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <form action="<?php echo site_url('user/login'); ?>" method="post">
            <div class="mb-3">
                <label for="user_name" class="form-label">User Name</label>
                <input type="text" name="user_name" id="user_name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="user_password" class="form-label">Password</label>
                <input type="password" name="user_password" id="user_password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>
    </div>
</body>
</html>