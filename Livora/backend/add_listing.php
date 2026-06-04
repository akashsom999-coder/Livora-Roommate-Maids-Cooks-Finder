<?php
// =============================================
// add_listing.php — Add Room or Service
// =============================================
require_once '../includes/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

$type = $_GET['type'] ?? 'roommate';
if (!in_array($type, ['roommate', 'service'])) {
    header('Location: ../pages/dashboard.php');
    exit;
}

$user_role = $_SESSION['user_role'];
$page_title = $type === 'roommate' ? 'Post a Room – Livora' : 'List Your Service – Livora';

$success = $_SESSION['listing_success'] ?? '';
$error   = $_SESSION['listing_error']   ?? '';
$old     = $_SESSION['listing_old']     ?? [];
unset($_SESSION['listing_success'], $_SESSION['listing_error'], $_SESSION['listing_old']);

$base = '../';
require_once '../includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <div class="section-eyebrow mb-2">
            <?= $type === 'roommate' ? '🏠 Rooms' : '⚙️ Services' ?>
        </div>
        <h1 class="text-white fw-700 mb-2" style="font-family:var(--font-display)">
            <?= $type === 'roommate' ? 'Post Your Room' : 'List Your Service' ?>
        </h1>
        <p class="mb-0" style="color:rgba(255,255,255,.7)">
            Fill in the details below — it only takes 2 minutes.
        </p>
    </div>
</div>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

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

            <!-- Tab Switcher -->
            <div class="d-flex gap-2 mb-4">
                <a href="add_listing.php?type=roommate"
                   class="btn rounded-pill btn-sm <?= $type==='roommate' ? 'btn-primary' : 'btn-outline-secondary' ?>">
                    🏠 Post a Room
                </a>
                <a href="add_listing.php?type=service"
                   class="btn rounded-pill btn-sm <?= $type==='service' ? 'btn-primary' : 'btn-outline-secondary' ?>">
                    ⚙️ List a Service
                </a>
            </div>

            <div class="content-card">
                <div class="content-card-header">
                    <span>
                        <i class="bi bi-plus-circle me-2 text-primary"></i>
                        <?= $type === 'roommate' ? 'Room Listing Details' : 'Service Listing Details' ?>
                    </span>
                </div>
                <div class="content-card-body">

                    <?php if ($type === 'roommate'): ?>
                    <!-- ===== ROOM FORM ===== -->
                    <form action="save_listing.php" method="POST" class="needs-validation" novalidate>
                        <input type="hidden" name="listing_type" value="roommate">

                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">Listing Title <span class="text-danger">*</span></label>
                                <input type="text" name="title" class="form-control"
                                       placeholder="e.g. Spacious 2BHK near Andheri Metro"
                                       value="<?= htmlspecialchars($old['title'] ?? '') ?>"
                                       required maxlength="200">
                                <div class="invalid-feedback">Please enter a descriptive title.</div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">City <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white"><i class="bi bi-geo-alt text-primary"></i></span>
                                    <input type="text" name="city" class="form-control border-start-0"
                                           placeholder="Mumbai, Delhi, Bangalore…"
                                           value="<?= htmlspecialchars($old['city'] ?? '') ?>"
                                           required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Area / Locality</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white"><i class="bi bi-pin-map text-primary"></i></span>
                                    <input type="text" name="area" class="form-control border-start-0"
                                           placeholder="Koramangala, Andheri West…"
                                           value="<?= htmlspecialchars($old['area'] ?? '') ?>">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Monthly Rent (₹) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white">₹</span>
                                    <input type="number" name="rent" class="form-control border-start-0"
                                           placeholder="12000" min="1000" max="500000"
                                           value="<?= htmlspecialchars($old['rent'] ?? '') ?>"
                                           required>
                                </div>
                                <div class="invalid-feedback">Please enter the monthly rent.</div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Room Type <span class="text-danger">*</span></label>
                                <select name="room_type" class="form-select" required>
                                    <option value="">Select type…</option>
                                    <?php
                                    $rtypes = ['private'=>'Private Room','shared'=>'Shared Room','studio'=>'Studio','1bhk'=>'1 BHK','2bhk'=>'2 BHK','3bhk'=>'3 BHK'];
                                    foreach ($rtypes as $v => $l):
                                    ?>
                                    <option value="<?= $v ?>" <?= ($old['room_type']??'')===$v?'selected':'' ?>><?= $l ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Gender Preference</label>
                                <select name="gender_pref" class="form-select">
                                    <option value="any"    <?= ($old['gender_pref']??'any')==='any'   ?'selected':'' ?>>Any Gender</option>
                                    <option value="male"   <?= ($old['gender_pref']??'')==='male'     ?'selected':'' ?>>Male Only</option>
                                    <option value="female" <?= ($old['gender_pref']??'')==='female'   ?'selected':'' ?>>Female Only</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Availability</label>
                                <select name="available" class="form-select">
                                    <option value="1">Available Now</option>
                                    <option value="0">Not Available</option>
                                </select>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Amenities</label>
                                <input type="text" name="amenities" class="form-control"
                                       placeholder="WiFi, AC, Geyser, Parking (comma-separated)"
                                       value="<?= htmlspecialchars($old['amenities'] ?? '') ?>">
                                <small class="text-muted">Separate with commas</small>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Preferences / Requirements</label>
                                <textarea name="preferences" class="form-control" rows="3"
                                          placeholder="Describe your ideal roommate, rules, etc."
                                          maxlength="500"><?= htmlspecialchars($old['preferences'] ?? '') ?></textarea>
                            </div>
                        </div>

                        <div class="mt-4 d-flex gap-2">
                            <button type="submit" class="btn btn-primary rounded-pill px-4 fw-600">
                                <i class="bi bi-plus-circle me-2"></i>Post Listing
                            </button>
                            <a href="../pages/dashboard.php" class="btn btn-outline-secondary rounded-pill px-4">Cancel</a>
                        </div>
                    </form>

                    <?php else: ?>
                    <!-- ===== SERVICE FORM ===== -->
                    <?php if (!in_array($user_role, ['maid','cook'])): ?>
                    <div class="text-center py-5">
                        <div style="font-size:3rem">⚠️</div>
                        <h6 class="fw-700 mt-3 mb-2">Service Provider Account Required</h6>
                        <p class="text-muted small mb-3">
                            Only users registered as Maid or Cook can list services.<br>
                            Please register a new account with the appropriate role.
                        </p>
                        <a href="../register.php" class="btn btn-primary rounded-pill">Register as Provider</a>
                    </div>
                    <?php else: ?>
                    <form action="save_listing.php" method="POST" class="needs-validation" novalidate>
                        <input type="hidden" name="listing_type" value="service">

                        <div class="row g-3">
                            <div class="col-md-8">
                                <label class="form-label">Your Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control"
                                       placeholder="Priya Sharma"
                                       value="<?= htmlspecialchars($old['name'] ?? $_SESSION['user_name']) ?>"
                                       required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Service Type <span class="text-danger">*</span></label>
                                <select name="type" class="form-select" required>
                                    <?php if ($user_role === 'maid'): ?>
                                    <option value="maid" selected>🧹 Maid / Cleaner</option>
                                    <?php elseif ($user_role === 'cook'): ?>
                                    <option value="cook" selected>👨‍🍳 Cook / Chef</option>
                                    <?php else: ?>
                                    <option value="maid">🧹 Maid</option>
                                    <option value="cook">👨‍🍳 Cook</option>
                                    <?php endif; ?>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">City <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white"><i class="bi bi-geo-alt text-primary"></i></span>
                                    <input type="text" name="city" class="form-control border-start-0"
                                           placeholder="Mumbai, Delhi…"
                                           value="<?= htmlspecialchars($old['city'] ?? '') ?>"
                                           required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Area / Locality</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white"><i class="bi bi-pin-map text-primary"></i></span>
                                    <input type="text" name="area" class="form-control border-start-0"
                                           placeholder="Koramangala, Bandra…"
                                           value="<?= htmlspecialchars($old['area'] ?? '') ?>">
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Price (₹) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white">₹</span>
                                    <input type="number" name="price" class="form-control border-start-0"
                                           placeholder="8000" min="100"
                                           value="<?= htmlspecialchars($old['price'] ?? '') ?>"
                                           required>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Price Type</label>
                                <select name="price_type" class="form-select">
                                    <option value="per_month" <?= ($old['price_type']??'')==='per_month' ?'selected':'' ?>>Per Month</option>
                                    <option value="per_day"   <?= ($old['price_type']??'')==='per_day'   ?'selected':'' ?>>Per Day</option>
                                    <option value="per_hour"  <?= ($old['price_type']??'')==='per_hour'  ?'selected':'' ?>>Per Hour</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Years of Experience</label>
                                <input type="number" name="experience" class="form-control"
                                       placeholder="3" min="0" max="50"
                                       value="<?= htmlspecialchars($old['experience'] ?? '0') ?>">
                            </div>

                            <div class="col-12">
                                <label class="form-label">Skills / Specialisations</label>
                                <input type="text" name="skills" class="form-control"
                                       placeholder="<?= $user_role === 'cook' ? 'North Indian, South Indian, Chinese, Rotis' : 'Sweeping, Mopping, Utensils, Laundry' ?>"
                                       value="<?= htmlspecialchars($old['skills'] ?? '') ?>">
                                <small class="text-muted">Comma-separated</small>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Availability / Working Hours</label>
                                <input type="text" name="availability" class="form-control"
                                       placeholder="Mon-Sat, 8AM-2PM"
                                       value="<?= htmlspecialchars($old['availability'] ?? '') ?>">
                            </div>

                            <div class="col-12">
                                <label class="form-label">About Your Service</label>
                                <textarea name="description" class="form-control" rows="4"
                                          placeholder="Describe your experience, what you specialise in, any special notes…"
                                          maxlength="600"><?= htmlspecialchars($old['description'] ?? '') ?></textarea>
                            </div>
                        </div>

                        <div class="mt-4 d-flex gap-2">
                            <button type="submit" class="btn btn-primary rounded-pill px-4 fw-600">
                                <i class="bi bi-plus-circle me-2"></i>List My Service
                            </button>
                            <a href="../pages/dashboard.php" class="btn btn-outline-secondary rounded-pill px-4">Cancel</a>
                        </div>
                    </form>
                    <?php endif; ?>
                    <?php endif; ?>

                </div>
            </div>

        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
