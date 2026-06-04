<?php
// =============================================
// register.php — User Registration Page
// =============================================
$page_title = 'Register – Livora';
require_once 'includes/db.php';

if (session_status() === PHP_SESSION_NONE) session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: pages/dashboard.php');
    exit;
}

$error   = $_SESSION['reg_error']   ?? '';
$success = $_SESSION['reg_success'] ?? '';
$old     = $_SESSION['reg_old']     ?? [];
unset($_SESSION['reg_error'], $_SESSION['reg_success'], $_SESSION['reg_old']);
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
        <div class="auth-card mx-auto" style="max-width:520px">
            <!-- Header -->
            <div class="auth-card-header">
                <div class="brand-icon mx-auto mb-3" style="width:52px;height:52px;font-size:1.4rem">
                    <i class="bi bi-person-plus-fill"></i>
                </div>
                <h3 class="fw-700 mb-1" style="font-family:var(--font-display)">Create Account</h3>
                <p class="mb-0 small" style="opacity:.85">Join Livora — it's free!</p>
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

                <form action="backend/register_process.php" method="POST" class="needs-validation" novalidate>

                    <!-- Name -->
                    <div class="mb-3">
                        <label class="form-label" for="name">Full Name</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="bi bi-person text-primary"></i></span>
                            <input type="text" class="form-control border-start-0" id="name" name="name"
                                   placeholder="Ravi Kumar"
                                   value="<?= htmlspecialchars($old['name'] ?? '') ?>"
                                   required minlength="2" maxlength="100">
                            <div class="invalid-feedback">Please enter your full name (min 2 characters).</div>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label class="form-label" for="email">Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="bi bi-envelope text-primary"></i></span>
                            <input type="email" class="form-control border-start-0" id="email" name="email"
                                   placeholder="you@example.com"
                                   value="<?= htmlspecialchars($old['email'] ?? '') ?>"
                                   required>
                            <div class="invalid-feedback">Please enter a valid email address.</div>
                        </div>
                    </div>

                    <!-- Phone -->
                    <div class="mb-3">
                        <label class="form-label" for="phone">Phone Number <span class="text-muted fw-400">(optional)</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="bi bi-telephone text-primary"></i></span>
                            <input type="tel" class="form-control border-start-0" id="phone" name="phone"
                                   placeholder="+91 98765 43210"
                                   value="<?= htmlspecialchars($old['phone'] ?? '') ?>">
                        </div>
                    </div>

                    <!-- City -->
                    <div class="mb-3">
                        <label class="form-label" for="city">City</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="bi bi-geo-alt text-primary"></i></span>
                            <input type="text" class="form-control border-start-0" id="city" name="city"
                                   placeholder="Mumbai, Delhi, Bangalore…"
                                   value="<?= htmlspecialchars($old['city'] ?? '') ?>">
                        </div>
                    </div>

                    <!-- Role -->
                    <div class="mb-3">
                        <label class="form-label">I am registering as</label>
                        <div class="row g-2">
                            <?php
                            $roles = [
                                ['user', '🏠', 'User / Seeker', 'Looking for room, maid, or cook'],
                                ['maid', '🧹', 'Maid / Helper', 'Offering cleaning services'],
                                ['cook', '👨‍🍳', 'Cook / Chef', 'Offering cooking services'],
                            ];
                            $sel_role = $old['role'] ?? 'user';
                            foreach ($roles as [$val, $ico, $label, $desc]):
                            ?>
                            <div class="col-12">
                                <div class="role-option <?= $sel_role === $val ? 'selected' : '' ?>"
                                     onclick="selectRole('<?= $val ?>', this)">
                                    <input type="radio" name="role" value="<?= $val ?>"
                                           id="role_<?= $val ?>"
                                           <?= $sel_role === $val ? 'checked' : '' ?> hidden>
                                    <span class="me-2"><?= $ico ?></span>
                                    <div>
                                        <div class="fw-600 small"><?= $label ?></div>
                                        <div class="text-muted" style="font-size:.75rem"><?= $desc ?></div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="mb-3">
                        <label class="form-label" for="password">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="bi bi-lock text-primary"></i></span>
                            <input type="password" class="form-control border-start-0 border-end-0"
                                   id="password" name="password"
                                   placeholder="Min 8 characters" required minlength="8">
                            <button type="button" class="toggle-password btn input-group-text bg-white"
                                    data-target="password">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        <!-- Strength meter -->
                        <div class="mt-2">
                            <div class="progress" style="height:4px; border-radius:2px;">
                                <div id="password-strength" class="progress-bar" style="width:0;transition:width .3s"></div>
                            </div>
                            <div id="strength-label" class="text-muted mt-1" style="font-size:.72rem"></div>
                        </div>
                        <div class="invalid-feedback">Password must be at least 8 characters.</div>
                    </div>

                    <!-- Confirm Password -->
                    <div class="mb-4">
                        <label class="form-label" for="confirm_password">Confirm Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="bi bi-shield-lock text-primary"></i></span>
                            <input type="password" class="form-control border-start-0 border-end-0"
                                   id="confirm_password" name="confirm_password"
                                   placeholder="Re-enter password" required>
                            <button type="button" class="toggle-password btn input-group-text bg-white"
                                    data-target="confirm_password">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        <div class="invalid-feedback">Passwords must match.</div>
                    </div>

                    <!-- Terms -->
                    <div class="mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="agree" required>
                            <label class="form-check-label small" for="agree">
                                I agree to the <a href="#" class="text-primary">Terms of Service</a>
                                and <a href="#" class="text-primary">Privacy Policy</a>
                            </label>
                            <div class="invalid-feedback">You must agree to the terms.</div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 fw-600">
                        <i class="bi bi-person-check me-2"></i>Create My Account
                    </button>
                </form>

                <div class="divider-text my-3">or</div>

                <div class="text-center small">
                    Already have an account?
                    <a href="login.php" class="text-primary fw-600">Sign In</a>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.role-option {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 14px;
    border: 1.5px solid var(--border);
    border-radius: var(--radius-md);
    cursor: pointer;
    transition: var(--transition);
    font-size: 0.88rem;
}
.role-option:hover { border-color: var(--primary); background: var(--primary-light); }
.role-option.selected { border-color: var(--primary); background: var(--primary-light); }
</style>

<script>
function selectRole(val, el) {
    document.querySelectorAll('.role-option').forEach(o => o.classList.remove('selected'));
    el.classList.add('selected');
    document.getElementById('role_' + val).checked = true;
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
