<?php
// =============================================
// save_listing.php — Insert Room or Service
// =============================================
require_once '../includes/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: add_listing.php?type=roommate');
    exit;
}

$user_id      = $_SESSION['user_id'];
$listing_type = $_POST['listing_type'] ?? '';

// ── ROOMMATE LISTING ──────────────────────────
if ($listing_type === 'roommate') {
    $title       = trim(filter_input(INPUT_POST, 'title',       FILTER_SANITIZE_SPECIAL_CHARS));
    $city        = trim(filter_input(INPUT_POST, 'city',        FILTER_SANITIZE_SPECIAL_CHARS));
    $area        = trim(filter_input(INPUT_POST, 'area',        FILTER_SANITIZE_SPECIAL_CHARS));
    $rent        = floatval($_POST['rent']        ?? 0);
    $room_type   = trim(filter_input(INPUT_POST, 'room_type',   FILTER_SANITIZE_SPECIAL_CHARS));
    $gender_pref = trim(filter_input(INPUT_POST, 'gender_pref', FILTER_SANITIZE_SPECIAL_CHARS));
    $preferences = trim(filter_input(INPUT_POST, 'preferences', FILTER_SANITIZE_SPECIAL_CHARS));
    $amenities   = trim(filter_input(INPUT_POST, 'amenities',   FILTER_SANITIZE_SPECIAL_CHARS));
    $available   = intval($_POST['available'] ?? 1);

    // Validate
    $errors = [];
    if (strlen($title) < 5)  $errors[] = 'Title must be at least 5 characters.';
    if (empty($city))         $errors[] = 'City is required.';
    if ($rent <= 0)           $errors[] = 'Please enter a valid rent amount.';
    if (!in_array($room_type, ['private','shared','studio','1bhk','2bhk','3bhk']))
        $errors[] = 'Please select a valid room type.';

    if ($errors) {
        $_SESSION['listing_error'] = implode(' ', $errors);
        $_SESSION['listing_old']   = $_POST;
        header('Location: add_listing.php?type=roommate');
        exit;
    }

    $stmt = $conn->prepare(
        "INSERT INTO roommates (user_id, title, city, area, rent, room_type, gender_pref, preferences, amenities, available)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );
    $stmt->bind_param('isssdssssi',
        $user_id, $title, $city, $area, $rent, $room_type, $gender_pref, $preferences, $amenities, $available
    );

    if ($stmt->execute()) {
        $stmt->close();
        $_SESSION['listing_success'] = 'Your room listing has been posted successfully!';
        $_SESSION['dash_success']    = 'Room listing posted! It is now live.';
        header('Location: ../pages/dashboard.php');
    } else {
        $stmt->close();
        $_SESSION['listing_error'] = 'Failed to post listing. Please try again.';
        header('Location: add_listing.php?type=roommate');
    }
    exit;
}

// ── SERVICE LISTING ───────────────────────────
if ($listing_type === 'service') {
    $name         = trim(filter_input(INPUT_POST, 'name',         FILTER_SANITIZE_SPECIAL_CHARS));
    $type         = trim(filter_input(INPUT_POST, 'type',         FILTER_SANITIZE_SPECIAL_CHARS));
    $city         = trim(filter_input(INPUT_POST, 'city',         FILTER_SANITIZE_SPECIAL_CHARS));
    $area         = trim(filter_input(INPUT_POST, 'area',         FILTER_SANITIZE_SPECIAL_CHARS));
    $price        = floatval($_POST['price']       ?? 0);
    $price_type   = trim(filter_input(INPUT_POST, 'price_type',   FILTER_SANITIZE_SPECIAL_CHARS));
    $experience   = intval($_POST['experience']    ?? 0);
    $skills       = trim(filter_input(INPUT_POST, 'skills',       FILTER_SANITIZE_SPECIAL_CHARS));
    $availability = trim(filter_input(INPUT_POST, 'availability', FILTER_SANITIZE_SPECIAL_CHARS));
    $description  = trim(filter_input(INPUT_POST, 'description',  FILTER_SANITIZE_SPECIAL_CHARS));

    $errors = [];
    if (strlen($name) < 2)          $errors[] = 'Name must be at least 2 characters.';
    if (!in_array($type, ['maid','cook'])) $errors[] = 'Invalid service type.';
    if (empty($city))                $errors[] = 'City is required.';
    if ($price <= 0)                 $errors[] = 'Please enter a valid price.';
    if (!in_array($price_type, ['per_hour','per_day','per_month']))
        $price_type = 'per_month';

    if ($errors) {
        $_SESSION['listing_error'] = implode(' ', $errors);
        $_SESSION['listing_old']   = $_POST;
        header('Location: add_listing.php?type=service');
        exit;
    }

    $stmt = $conn->prepare(
        "INSERT INTO services (user_id, name, type, city, area, price, price_type, experience, skills, availability, description)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );
    $stmt->bind_param('issssdsisss',
        $user_id, $name, $type, $city, $area, $price, $price_type, $experience, $skills, $availability, $description
    );

    if ($stmt->execute()) {
        $stmt->close();
        $_SESSION['dash_success'] = 'Service listed successfully! It is now visible to users.';
        header('Location: ../pages/dashboard.php');
    } else {
        $stmt->close();
        $_SESSION['listing_error'] = 'Failed to list service. Please try again.';
        header('Location: add_listing.php?type=service');
    }
    exit;
}

// Fallback
header('Location: ../pages/dashboard.php');
exit;
