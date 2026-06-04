<?php
// =============================================
// login.php — Login Page
// =============================================
$page_title = 'Login – Livora';
if (session_status() === PHP_SESSION_NONE) session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: pages/dashboard.php');
    exit;
}

$error   = $_SESSION['login_error']   ?? '';
$success = $_SESSION['login_success'] ?? '';
unset($_SESSION['login_error'], $_SESSION['login_success']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title><?= $page_title ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>

<?php $base = ''; require_once 'includes/header.php'; ?>

<section class="form-section">
    <div class="container py-5">
        <div class="auth-card mx-auto" style="max-width:440px">
            <div class="auth-card-header">
                <div class="brand-icon mx-auto mb-3" style="width:52px;height:52px;font-size:1.4rem">
                    <i class="bi bi-box-arrow-in-right"></i>
                </div>
                <h3 class="fw-700 mb-1" style="font-family:var(--font-display)">Welcome Back</h3>
                <p class="mb-0 small" style="opacity:.85">Sign in to your Livora account</p>
            </div>

            <div class="auth-card-body">
                <?php if ($error): ?>
                <div class="flash-alert alert alert-danger mb-4">
                    <i class="bi bi-exclamation-triangle me-2"></i><?= htmlspecialchars($error) ?>
                </div>
                <?php endif; ?>
                <?php if ($success): ?>
                <div class="flash-alert alert alert-success mb-4">
                    <i class="bi bi-check-circle me-2"></i><?= htmlspecialchars($success) ?>
                </div>
                <?php endif; ?>

                <form action="backend/login_process.php" method="POST" class="needs-validation" novalidate>

                    <div class="mb-3">
                        <label class="form-label" for="email">Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="bi bi-envelope text-primary"></i></span>
                            <input type="email" class="form-control border-start-0" id="email" name="email"
                                   placeholder="you@example.com" required autofocus>
                            <div class="invalid-feedback">Please enter your email.</div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label d-flex justify-content-between" for="password">
                            Password
                            <a href="#" class="text-primary small">Forgot password?</a>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="bi bi-lock text-primary"></i></span>
                            <input type="password" class="form-control border-start-0 border-end-0"
                                   id="password" name="password" placeholder="••••••••" required>
                            <button type="button" class="toggle-password btn input-group-text bg-white"
                                    data-target="password">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        <div class="invalid-feedback">Please enter your password.</div>
                    </div>

                    <div class="mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="remember" name="remember">
                            <label class="form-check-label small" for="remember">Remember me for 30 days</label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 fw-600">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
                    </button>
                </form>

                <!-- Demo credentials -->
                <div class="mt-4 p-3 rounded-lg" style="background:var(--bg-soft);border:1.5px solid var(--border)">
                    <div class="fw-600 small mb-2 text-muted">🔑 Demo Credentials</div>
                    <div class="small text-muted lh-lg">
                        <strong>User:</strong> admin@livora.com<br>
                        <strong>Password:</strong> password<br>
                        <small class="text-muted">(All seed users share same password)</small>
                    </div>
                </div>

                <div class="divider-text my-3">or</div>

                <div class="text-center small">
                    Don't have an account?
                    <a href="register.php" class="text-primary fw-600">Create one free</a>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
