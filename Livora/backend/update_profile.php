<?php
// =============================================
// update_profile.php — Profile Update Handler
// =============================================
require_once '../includes/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../pages/profile.php');
    exit;
}

$user_id      = $_SESSION['user_id'];
$name         = trim(filter_input(INPUT_POST, 'name',  FILTER_SANITIZE_SPECIAL_CHARS));
$phone        = trim(filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_SPECIAL_CHARS));
$city         = trim(filter_input(INPUT_POST, 'city',  FILTER_SANITIZE_SPECIAL_CHARS));
$bio          = trim(filter_input(INPUT_POST, 'bio',   FILTER_SANITIZE_SPECIAL_CHARS));
$new_password = $_POST['new_password']      ?? '';
$confirm_pass = $_POST['confirm_password']  ?? '';

// Validate name
if (strlen($name) < 2) {
    $_SESSION['profile_error'] = 'Name must be at least 2 characters.';
    header('Location: ../pages/profile.php');
    exit;
}

// Password change requested?
$password_sql  = '';
$password_bind = '';
$hashed = null;

if ($new_password !== '') {
    if (strlen($new_password) < 8) {
        $_SESSION['profile_error'] = 'New password must be at least 8 characters.';
        header('Location: ../pages/profile.php');
        exit;
    }
    if ($new_password !== $confirm_pass) {
        $_SESSION['profile_error'] = 'New passwords do not match.';
        header('Location: ../pages/profile.php');
        exit;
    }
    $hashed = password_hash($new_password, PASSWORD_BCRYPT);
}

if ($hashed) {
    $stmt = $conn->prepare(
        "UPDATE users SET name=?, phone=?, city=?, bio=?, password=? WHERE id=?"
    );
    $stmt->bind_param('sssssi', $name, $phone, $city, $bio, $hashed, $user_id);
} else {
    $stmt = $conn->prepare(
        "UPDATE users SET name=?, phone=?, city=?, bio=? WHERE id=?"
    );
    $stmt->bind_param('ssssi', $name, $phone, $city, $bio, $user_id);
}

if ($stmt->execute()) {
    $stmt->close();
    // Update session name
    $_SESSION['user_name'] = $name;
    $_SESSION['profile_success'] = 'Profile updated successfully!';
} else {
    $stmt->close();
    $_SESSION['profile_error'] = 'Update failed. Please try again.';
}

header('Location: ../pages/profile.php');
exit;
