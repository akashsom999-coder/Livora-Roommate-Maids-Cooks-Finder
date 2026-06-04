<?php
// =============================================
// profile.php — User Profile Page
// =============================================
$page_title = 'My Profile – Livora';
require_once '../includes/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$stmt    = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param('i', $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

$success = $_SESSION['profile_success'] ?? '';
$error   = $_SESSION['profile_error']   ?? '';
unset($_SESSION['profile_success'], $_SESSION['profile_error']);

$base = '../';
require_once '../includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <div class="section-eyebrow mb-2"><i class="bi bi-person me-1"></i>Account</div>
        <h1 class="text-white fw-700 mb-0" style="font-family:var(--font-display)">My Profile</h1>
    </div>
</div>

<div class="container py-5">
    <?php if ($success): ?>
    <div class="flash-alert alert alert-success mb-4">
        <i class="bi bi-check-circle me-2"></i><?= htmlspecialchars($success) ?>
    </div>
    <?php endif; ?>
    <?php if ($error): ?>
    <div class="flash-alert alert alert-danger mb-4">
        <i class="bi bi-exclamation-triangle me-2"></i><?= htmlspecialchars($error) ?>
    </div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- Profile card -->
        <div class="col-lg-4">
            <div class="content-card text-center p-4">
                <div class="profile-avatar mx-auto mb-3">
                    <?= strtoupper($user['name'][0]) ?>
                </div>
                <h5 class="fw-700 mb-1"><?= htmlspecialchars($user['name']) ?></h5>
                <div class="mb-2">
                    <span class="badge-role badge-<?= $user['role'] ?> me-1"><?= ucfirst($user['role']) ?></span>
                </div>
                <?php if ($user['city']): ?>
                <div class="text-muted small"><i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($user['city']) ?></div>
                <?php endif; ?>
                <?php if ($user['bio']): ?>
                <p class="text-muted small mt-3 mb-0 lh-lg"><?= htmlspecialchars($user['bio']) ?></p>
                <?php endif; ?>
                <hr class="my-3">
                <div class="d-flex justify-content-around text-center small text-muted">
                    <div>
                        <div class="fw-700 text-dark">
                            <?= mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM roommates WHERE user_id=$user_id"))['c'] ?>
                        </div>
                        <div>Rooms</div>
                    </div>
                    <div>
                        <div class="fw-700 text-dark">
                            <?= mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM services WHERE user_id=$user_id"))['c'] ?>
                        </div>
                        <div>Services</div>
                    </div>
                    <div>
                        <div class="fw-700 text-dark">
                            <?= mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM bookings WHERE sender_id=$user_id"))['c'] ?>
                        </div>
                        <div>Bookings</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Form -->
        <div class="col-lg-8">
            <div class="content-card">
                <div class="content-card-header">
                    <span><i class="bi bi-pencil me-2 text-primary"></i>Edit Profile</span>
                </div>
                <div class="content-card-body">
                    <form action="../backend/update_profile.php" method="POST" class="needs-validation" novalidate>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Full Name</label>
                                <input type="text" name="name" class="form-control"
                                       value="<?= htmlspecialchars($user['name']) ?>" required minlength="2">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control"
                                       value="<?= htmlspecialchars($user['email']) ?>" readonly
                                       style="background:var(--bg-soft);color:var(--text-mid)">
                                <small class="text-muted">Email cannot be changed</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white"><i class="bi bi-telephone text-primary"></i></span>
                                    <input type="tel" name="phone" class="form-control border-start-0"
                                           value="<?= htmlspecialchars($user['phone'] ?? '') ?>"
                                           placeholder="+91 98765 43210">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">City</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white"><i class="bi bi-geo-alt text-primary"></i></span>
                                    <input type="text" name="city" class="form-control border-start-0"
                                           value="<?= htmlspecialchars($user['city'] ?? '') ?>"
                                           placeholder="Mumbai, Delhi…">
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Bio / About Me</label>
                                <textarea name="bio" class="form-control" rows="3"
                                          placeholder="Tell others a bit about yourself…"
                                          maxlength="500"><?= htmlspecialchars($user['bio'] ?? '') ?></textarea>
                            </div>
                        </div>

                        <hr class="my-4">
                        <h6 class="fw-700 mb-3">Change Password <span class="text-muted fw-400 small">(leave blank to keep current)</span></h6>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">New Password</label>
                                <div class="input-group">
                                    <input type="password" name="new_password" id="new_password"
                                           class="form-control border-end-0" placeholder="Min 8 characters" minlength="8">
                                    <button type="button" class="toggle-password btn input-group-text bg-white"
                                            data-target="new_password"><i class="bi bi-eye"></i></button>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Confirm New Password</label>
                                <div class="input-group">
                                    <input type="password" name="confirm_password" id="confirm_password"
                                           class="form-control border-end-0" placeholder="Re-enter password">
                                    <button type="button" class="toggle-password btn input-group-text bg-white"
                                            data-target="confirm_password"><i class="bi bi-eye"></i></button>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 d-flex gap-2">
                            <button type="submit" class="btn btn-primary rounded-pill px-4 fw-600">
                                <i class="bi bi-check2 me-2"></i>Save Changes
                            </button>
                            <a href="dashboard.php" class="btn btn-outline-secondary rounded-pill px-4">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
