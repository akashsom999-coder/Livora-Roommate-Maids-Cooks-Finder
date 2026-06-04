<?php
// =============================================
// edit_listing.php — Edit Room or Service
// =============================================
require_once '../includes/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

$type    = $_GET['type'] ?? '';
$id      = intval($_GET['id'] ?? 0);
$user_id = $_SESSION['user_id'];

if (!in_array($type, ['roommate','service']) || !$id) {
    header('Location: ../pages/dashboard.php');
    exit;
}

// Fetch existing record — verify ownership
if ($type === 'roommate') {
    $stmt = $conn->prepare("SELECT * FROM roommates WHERE id = ? AND user_id = ?");
} else {
    $stmt = $conn->prepare("SELECT * FROM services WHERE id = ? AND user_id = ?");
}
$stmt->bind_param('ii', $id, $user_id);
$stmt->execute();
$listing = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$listing) {
    $_SESSION['dash_error'] = 'Listing not found or you do not have permission to edit it.';
    header('Location: ../pages/dashboard.php');
    exit;
}

// ── Handle POST (update) ──────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if ($type === 'roommate') {
        $title       = trim(filter_input(INPUT_POST, 'title',       FILTER_SANITIZE_SPECIAL_CHARS));
        $city        = trim(filter_input(INPUT_POST, 'city',        FILTER_SANITIZE_SPECIAL_CHARS));
        $area        = trim(filter_input(INPUT_POST, 'area',        FILTER_SANITIZE_SPECIAL_CHARS));
        $rent        = floatval($_POST['rent']        ?? 0);
        $room_type   = trim(filter_input(INPUT_POST, 'room_type',   FILTER_SANITIZE_SPECIAL_CHARS));
        $gender_pref = trim(filter_input(INPUT_POST, 'gender_pref', FILTER_SANITIZE_SPECIAL_CHARS));
        $preferences = trim(filter_input(INPUT_POST, 'preferences', FILTER_SANITIZE_SPECIAL_CHARS));
        $amenities   = trim(filter_input(INPUT_POST, 'amenities',   FILTER_SANITIZE_SPECIAL_CHARS));
        $available   = intval($_POST['available'] ?? 1);

        if (!$title || !$city || $rent <= 0) {
            $edit_error = 'Please fill in all required fields.';
        } else {
            $stmt = $conn->prepare(
                "UPDATE roommates SET title=?,city=?,area=?,rent=?,room_type=?,gender_pref=?,preferences=?,amenities=?,available=?
                 WHERE id=? AND user_id=?"
            );
            $stmt->bind_param('sssdssssiii', $title,$city,$area,$rent,$room_type,$gender_pref,$preferences,$amenities,$available,$id,$user_id);
            if ($stmt->execute()) {
                $stmt->close();
                $_SESSION['dash_success'] = 'Room listing updated successfully!';
                header('Location: ../pages/dashboard.php');
                exit;
            }
            $stmt->close();
            $edit_error = 'Update failed. Please try again.';
        }
    } else {
        $name         = trim(filter_input(INPUT_POST, 'name',         FILTER_SANITIZE_SPECIAL_CHARS));
        $city         = trim(filter_input(INPUT_POST, 'city',         FILTER_SANITIZE_SPECIAL_CHARS));
        $area         = trim(filter_input(INPUT_POST, 'area',         FILTER_SANITIZE_SPECIAL_CHARS));
        $price        = floatval($_POST['price']       ?? 0);
        $price_type   = trim(filter_input(INPUT_POST, 'price_type',   FILTER_SANITIZE_SPECIAL_CHARS));
        $experience   = intval($_POST['experience']    ?? 0);
        $skills       = trim(filter_input(INPUT_POST, 'skills',       FILTER_SANITIZE_SPECIAL_CHARS));
        $availability = trim(filter_input(INPUT_POST, 'availability', FILTER_SANITIZE_SPECIAL_CHARS));
        $description  = trim(filter_input(INPUT_POST, 'description',  FILTER_SANITIZE_SPECIAL_CHARS));

        if (!$name || !$city || $price <= 0) {
            $edit_error = 'Please fill in all required fields.';
        } else {
            $stmt = $conn->prepare(
                "UPDATE services SET name=?,city=?,area=?,price=?,price_type=?,experience=?,skills=?,availability=?,description=?
                 WHERE id=? AND user_id=?"
            );
            $stmt->bind_param('sssdsisssii', $name,$city,$area,$price,$price_type,$experience,$skills,$availability,$description,$id,$user_id);
            if ($stmt->execute()) {
                $stmt->close();
                $_SESSION['dash_success'] = 'Service listing updated successfully!';
                header('Location: ../pages/dashboard.php');
                exit;
            }
            $stmt->close();
            $edit_error = 'Update failed. Please try again.';
        }
    }

    // Re-fetch after failed update
    if ($type === 'roommate') {
        $stmt = $conn->prepare("SELECT * FROM roommates WHERE id=? AND user_id=?");
    } else {
        $stmt = $conn->prepare("SELECT * FROM services WHERE id=? AND user_id=?");
    }
    $stmt->bind_param('ii', $id, $user_id);
    $stmt->execute();
    $listing = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

$page_title = 'Edit Listing – Livora';
$base = '../';
require_once '../includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <div class="section-eyebrow mb-2">✏️ Edit</div>
        <h1 class="text-white fw-700 mb-0" style="font-family:var(--font-display)">
            Edit <?= $type === 'roommate' ? 'Room Listing' : 'Service Listing' ?>
        </h1>
    </div>
</div>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <?php if (!empty($edit_error)): ?>
            <div class="flash-alert alert alert-danger mb-4">
                <i class="bi bi-exclamation-triangle me-2"></i><?= htmlspecialchars($edit_error) ?>
            </div>
            <?php endif; ?>

            <div class="content-card">
                <div class="content-card-header">
                    <span><i class="bi bi-pencil me-2 text-primary"></i>
                        Edit <?= $type === 'roommate' ? 'Room' : 'Service' ?> Details
                    </span>
                    <a href="../pages/dashboard.php" class="btn btn-sm btn-outline-secondary rounded-pill">
                        ← Back
                    </a>
                </div>
                <div class="content-card-body">

                    <?php if ($type === 'roommate'): ?>
                    <form method="POST" class="needs-validation" novalidate>
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">Title <span class="text-danger">*</span></label>
                                <input type="text" name="title" class="form-control"
                                       value="<?= htmlspecialchars($listing['title']) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">City <span class="text-danger">*</span></label>
                                <input type="text" name="city" class="form-control"
                                       value="<?= htmlspecialchars($listing['city']) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Area</label>
                                <input type="text" name="area" class="form-control"
                                       value="<?= htmlspecialchars($listing['area'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Monthly Rent (₹) <span class="text-danger">*</span></label>
                                <input type="number" name="rent" class="form-control"
                                       value="<?= $listing['rent'] ?>" required min="1">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Room Type</label>
                                <select name="room_type" class="form-select">
                                    <?php foreach (['private'=>'Private Room','shared'=>'Shared Room','studio'=>'Studio','1bhk'=>'1 BHK','2bhk'=>'2 BHK','3bhk'=>'3 BHK'] as $v=>$l): ?>
                                    <option value="<?= $v ?>" <?= $listing['room_type']===$v?'selected':'' ?>><?= $l ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Gender Preference</label>
                                <select name="gender_pref" class="form-select">
                                    <option value="any"    <?= $listing['gender_pref']==='any'   ?'selected':'' ?>>Any</option>
                                    <option value="male"   <?= $listing['gender_pref']==='male'  ?'selected':'' ?>>Male</option>
                                    <option value="female" <?= $listing['gender_pref']==='female'?'selected':'' ?>>Female</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Available?</label>
                                <select name="available" class="form-select">
                                    <option value="1" <?= $listing['available']?'selected':'' ?>>Yes – Available</option>
                                    <option value="0" <?= !$listing['available']?'selected':'' ?>>No – Unavailable</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Amenities</label>
                                <input type="text" name="amenities" class="form-control"
                                       value="<?= htmlspecialchars($listing['amenities'] ?? '') ?>"
                                       placeholder="WiFi, AC, Geyser…">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Preferences</label>
                                <textarea name="preferences" class="form-control" rows="3"><?= htmlspecialchars($listing['preferences'] ?? '') ?></textarea>
                            </div>
                        </div>
                        <div class="mt-4 d-flex gap-2">
                            <button type="submit" class="btn btn-primary rounded-pill px-4 fw-600">
                                <i class="bi bi-check2 me-2"></i>Update Listing
                            </button>
                            <a href="../pages/dashboard.php" class="btn btn-outline-secondary rounded-pill px-4">Cancel</a>
                        </div>
                    </form>

                    <?php else: ?>
                    <form method="POST" class="needs-validation" novalidate>
                        <div class="row g-3">
                            <div class="col-md-8">
                                <label class="form-label">Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control"
                                       value="<?= htmlspecialchars($listing['name']) ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Type</label>
                                <input type="text" class="form-control"
                                       value="<?= ucfirst($listing['type']) ?>" readonly
                                       style="background:var(--bg-soft)">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">City <span class="text-danger">*</span></label>
                                <input type="text" name="city" class="form-control"
                                       value="<?= htmlspecialchars($listing['city']) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Area</label>
                                <input type="text" name="area" class="form-control"
                                       value="<?= htmlspecialchars($listing['area'] ?? '') ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Price (₹) <span class="text-danger">*</span></label>
                                <input type="number" name="price" class="form-control"
                                       value="<?= $listing['price'] ?>" required min="1">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Price Type</label>
                                <select name="price_type" class="form-select">
                                    <option value="per_month" <?= $listing['price_type']==='per_month'?'selected':'' ?>>Per Month</option>
                                    <option value="per_day"   <?= $listing['price_type']==='per_day'  ?'selected':'' ?>>Per Day</option>
                                    <option value="per_hour"  <?= $listing['price_type']==='per_hour' ?'selected':'' ?>>Per Hour</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Experience (yrs)</label>
                                <input type="number" name="experience" class="form-control"
                                       value="<?= $listing['experience'] ?>" min="0">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Skills</label>
                                <input type="text" name="skills" class="form-control"
                                       value="<?= htmlspecialchars($listing['skills'] ?? '') ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Availability</label>
                                <input type="text" name="availability" class="form-control"
                                       value="<?= htmlspecialchars($listing['availability'] ?? '') ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Description</label>
                                <textarea name="description" class="form-control" rows="4"><?= htmlspecialchars($listing['description'] ?? '') ?></textarea>
                            </div>
                        </div>
                        <div class="mt-4 d-flex gap-2">
                            <button type="submit" class="btn btn-primary rounded-pill px-4 fw-600">
                                <i class="bi bi-check2 me-2"></i>Update Service
                            </button>
                            <a href="../pages/dashboard.php" class="btn btn-outline-secondary rounded-pill px-4">Cancel</a>
                        </div>
                    </form>
                    <?php endif; ?>

                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
