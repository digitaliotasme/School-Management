<?php
/**
 * index.php (Login Page) with Image Security Code
 */

require_once 'includes/auth.php';

// If already logged in, redirect to role-specific dashboard
if (isLoggedIn()) {
    redirect(BASE_URL . '/' . getRoleRedirect($_SESSION['role']));
}

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $security = strtolower(trim($_POST['security_code'] ?? ''));
    $captchaAnswer = strtolower($_SESSION['captcha_code'] ?? '');

    // 1. Verify Security Code First (Case-Insensitive)
    if ($captchaAnswer === '' || $security !== $captchaAnswer) {
        $error = 'Incorrect security code! Please try again.';
        // Clear the code so the image reloads
        unset($_SESSION['captcha_code']);
    } 
    // 2. Then Verify Username and Password
    else if ($username === '' || $password === '') {
        $error = 'Please enter both username and password.';
    } else {
        $user = login($username, $password);
        if ($user) {
            redirect(BASE_URL . '/' . getRoleRedirect($user['role']));
        } else {
            $error = 'Invalid username or password!';
            unset($_SESSION['captcha_code']);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Smart School Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            background: linear-gradient(135deg, #4e54c8 0%, #8f94fb 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            font-family: 'Segoe UI', system-ui, sans-serif;
            padding: 20px;
        }
        .login-wrapper {
            background: rgba(255, 255, 255, 0.97);
            border-radius: 20px;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            max-width: 900px;
            width: 100%;
            animation: fadeInUp 0.6s ease-out;
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .login-left {
            background: linear-gradient(135deg, #4e54c8 0%, #8f94fb 100%);
            color: #fff;
            padding: 60px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            height: 100%;
            min-height: 550px;
        }
        .login-left h2 { font-weight: 700; margin-bottom: 15px; font-size: 28px; letter-spacing: 1px; }
        .login-left p  { opacity: 0.9; font-size: 15px; line-height: 1.6; }
        .login-left .icon { font-size: 90px; margin-bottom: 25px; opacity: 0.95; }
        .login-left .features {
            list-style: none;
            padding: 0;
            margin-top: 30px;
            text-align: left;
            width: 100%;
            max-width: 240px;
        }
        .login-left .features li {
            padding: 8px 0;
            font-size: 14px;
            opacity: 0.9;
        }
        .login-left .features li i { margin-right: 10px; color: #38ef7d; }
        .login-right { padding: 50px 45px; }
        .login-right h3 { font-weight: 700; color: #333; margin-bottom: 8px; font-size: 26px; }
        .login-right .subtitle { color: #888; font-size: 14px; margin-bottom: 30px; }
        .form-label { font-weight: 600; font-size: 13px; color: #444; margin-bottom: 6px; }
        .form-control {
            border-radius: 10px;
            padding: 13px 15px;
            border: 2px solid #e8eaf0;
            font-size: 15px;
            transition: 0.2s;
        }
        .form-control:focus {
            border-color: #4e54c8;
            box-shadow: 0 0 0 4px rgba(78, 84, 200, 0.1);
        }
        .input-icon-wrap { position: relative; }
        .input-icon-wrap i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #aaa;
            font-size: 18px;
        }
        .input-icon-wrap .form-control { padding-left: 45px; }
        .btn-login {
            background: linear-gradient(135deg, #4e54c8 0%, #8f94fb 100%);
            border: none;
            color: #fff;
            padding: 13px;
            border-radius: 10px;
            font-weight: 600;
            width: 100%;
            font-size: 15px;
            transition: 0.3s;
            letter-spacing: 0.5px;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(78, 84, 200, 0.4);
            color: #fff;
        }
        .btn-login:active { transform: translateY(0); }
        .alert {
            border-radius: 10px;
            border: none;
            font-size: 14px;
        }
        .alert-danger {
            background: #fff0f0;
            color: #c53030;
            border-left: 4px solid #c53030;
        }
        .hint {
            text-align: center;
            color: #888;
            font-size: 12.5px;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px dashed #e0e0e0;
        }
        .hint code {
            background: #f5f7fa;
            padding: 2px 6px;
            border-radius: 4px;
            color: #4e54c8;
            font-size: 12px;
        }
        .school-badge {
            display: inline-block;
            background: rgba(255, 255, 255, 0.2);
            padding: 4px 14px;
            border-radius: 20px;
            font-size: 11px;
            letter-spacing: 2px;
            margin-bottom: 15px;
            text-transform: uppercase;
        }
        
        .captcha-img {
            border-radius: 10px;
            border: 2px solid #4e54c8;
            cursor: pointer;
            height: 50px;
            width: 160px;
            object-fit: cover;
        }

        @media (max-width: 768px) {
            .login-left { display: none; }
            .login-right { padding: 40px 25px; }
        }
    </style>
</head>
<body>

<div class="login-wrapper">
    <div class="row g-0">
        <div class="col-md-5">
            <div class="login-left">
                <i class="bi bi-mortarboard-fill icon"></i>
                <span class="school-badge">KG — GRADE 12</span>
                <h2>Smart School MS</h2>
                <p>Complete School Management System</p>
                <ul class="features">
                    <li><i class="bi bi-check-circle-fill"></i> Student Registration</li>
					<li><i class="bi bi-check-circle-fill"></i> Staff Registration</li>
                    <li><i class="bi bi-check-circle-fill"></i> Grade Management</li>
                    <li><i class="bi bi-check-circle-fill"></i> Auto Certificates</li>
                    <li><i class="bi bi-check-circle-fill"></i> Reports & Exports</li>
                </ul>
            </div>
        </div>
        <div class="col-md-7">
            <div class="login-right">
                <h3>Welcome Back! 👋</h3>
                <p class="subtitle">Sign in to continue to your dashboard</p>

                <?php if ($error): ?>
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-triangle-fill"></i> <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>

                <?php if (isset($_GET['error']) && $_GET['error'] === 'unauthorized'): ?>
                    <div class="alert alert-danger">
                        <i class="bi bi-shield-lock-fill"></i> You are not authorized to access that page.
                    </div>
                <?php endif; ?>

                <form method="POST" autocomplete="off">
                    <div class="mb-3">
                        <label class="form-label">USERNAME</label>
                        <div class="input-icon-wrap">
                            <i class="bi bi-person-fill"></i>
                            <input type="text" name="username" class="form-control"
                                   placeholder="Enter your username"
                                   value="<?= htmlspecialchars($username) ?>"
                                   required autofocus>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">PASSWORD</label>
                        <div class="input-icon-wrap">
                            <i class="bi bi-lock-fill"></i>
                            <input type="password" name="password" class="form-control"
                                   placeholder="Enter your password" required>
                        </div>
                    </div>

                    <!-- NEW IMAGE SECURITY CODE -->
                    <div class="mb-4">
                        <label class="form-label">SECURITY CODE</label>
                        <div class="row g-2 align-items-center">
                            <div class="col-5 text-center">
                                <!-- Click to refresh the image -->
                                <img src="captcha.php" 
                                     class="captcha-img" 
                                     alt="CAPTCHA"
                                     title="Click to refresh"
                                     onclick="this.src='captcha.php?'+Math.random();">
                            </div>
                            <div class="col-7">
                                <div class="input-icon-wrap">
                                    <i class="bi bi-shield-check"></i>
                                    <input type="text" name="security_code" class="form-control"
                                           placeholder="Enter code" required autocomplete="off" maxlength="6">
                                </div>
                            </div>
                        </div>
                        <small class="text-muted mt-1 d-block" style="font-size: 11px;">
                            <i class="bi bi-info-circle"></i> Type the letters and numbers shown in the image.
                        </small>
                    </div>

                    <button type="submit" class="btn-login">
                        <i class="bi bi-box-arrow-in-right"></i> Sign In
                    </button>
                </form>

                <div class="hint">
                    <i class="bi bi-info-circle"></i>
                    Default password = username in lowercase + <code>**</code>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>