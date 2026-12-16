<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body class="bg-light d-flex align-items-center justify-content-center vh-100">
<div class="card p-4" style="width: 350px;">
    <h3 class="card-title text-center mb-3">Login</h3>
    <?php if ($this->session->flashdata('login_error')): ?>
        <div class="alert alert-danger mt-3" role="alert">
            <?php echo $this->session->flashdata('login_error'); ?>
        </div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('login_success')): ?>
        <div class="alert alert-success mt-3" role="alert">
            <?php echo $this->session->flashdata('login_success'); ?>
        </div>
    <?php endif; ?>
    <?php echo form_open('login/login'); ?>
    <div class="form-group">
        <label>User Name</label>
        <input type="text" name="user_name" class="form-control" required>
    </div>
    <div class="form-group">
        <label>Password</label>
        <input type="password" name="user_password" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary w-100 mt-3">Login</button>
    <?php echo form_close(); ?>
</div>
</body>
</html>