<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .password-toggle {
            cursor: pointer;
            border: 0;
            background: transparent;
            color: #6c757d;
            font-size: 1rem;
            line-height: 1;
            padding: 0;
        }

        .password-toggle:focus {
            outline: none;
            color: #0d6efd;
        }

        .password-toggle:hover {
            color: #0d6efd;
        }

        .input-group-text {
            background-color: #fff;
            border-left: 0;
        }

        .password-input {
            border-right: 0;
        }

        .password-input:focus {
            box-shadow: none;
        }

        .input-group:focus-within .password-input,
        .input-group:focus-within .input-group-text {
            border-color: #80bdff;
        }
    </style>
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
            <input type="text" name="user_name" class="form-control" placeholder="" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <div class="input-group">
                <input type="password" name="user_password" id="user_password"
                    class="form-control password-input" placeholder="Password" required>
                <div class="input-group-text">
                    <button type="button" id="togglePassword" class="password-toggle"
                        aria-label="Show password" title="Show password">
                        <i class="bi bi-eye" id="passwordIcon"></i>
                    </button>
                </div>
            </div>
        </div>
        <button type="submit" class="btn btn-primary w-100 mt-3">Login</button>
        <?php echo form_close(); ?>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var toggleBtn = document.getElementById('togglePassword');
            var pwdInput  = document.getElementById('user_password');
            var pwdIcon   = document.getElementById('passwordIcon');
            if (!toggleBtn || !pwdInput || !pwdIcon) return;

            toggleBtn.addEventListener('click', function () {
                var isHidden = pwdInput.type === 'password';
                pwdInput.type = isHidden ? 'text' : 'password';
                pwdIcon.className = isHidden ? 'bi bi-eye-slash' : 'bi bi-eye';
                toggleBtn.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');
                toggleBtn.setAttribute('title', isHidden ? 'Hide password' : 'Show password');
                pwdInput.focus();
            });
        });
    </script>
</body>

</html>