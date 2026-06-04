<?php
// =============================================
// login_process.php — Login Handler
// =============================================
require_once '../includes/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../login.php');
    exit;
}

$email    = trim(filter_input(INPUT_POST, 'email',    FILTER_SANITIZE_EMAIL));
$password = $_POST['password'] ?? '';
$remember = isset($_POST['remember']);

// ── Basic validation ──────────────────────────
if (!$email || !$password) {
    $_SESSION['login_error'] = 'Please enter your email and password.';
    header('Location: ../login.php');
    exit;
}

// ── Fetch user ─────────────────────────────────
$stmt = $conn->prepare("SELECT id, name, email, password, role FROM users WHERE email = ?");
$stmt->bind_param('s', $email);
$stmt->execute();
$result = $stmt->get_result();
$user   = $result->fetch_assoc();
$stmt->close();

if (!$user || !password_verify($password, $user['password'])) {
    $_SESSION['login_error'] = 'Invalid email or password. Please try again.';
    header('Location: ../login.php');
    exit;
}

// ── Set session ───────────────────────────────
session_regenerate_id(true); // prevent session fixation

$_SESSION['user_id']    = $user['id'];
$_SESSION['user_name']  = $user['name'];
$_SESSION['user_email'] = $user['email'];
$_SESSION['user_role']  = $user['role'];

// Remember-me cookie (30 days)
if ($remember) {
    $token = bin2hex(random_bytes(32));
    setcookie('livora_remember', $token, time() + (30 * 24 * 3600), '/', '', false, true);
}

$_SESSION['dash_success'] = 'Welcome back, ' . $user['name'] . '!';
header('Location: ../pages/dashboard.php');
exit;
