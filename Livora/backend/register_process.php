<?php
// =============================================
// register_process.php — Registration Handler
// =============================================
require_once '../includes/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../register.php');
    exit;
}

// Collect & sanitize inputs
$name     = trim(filter_input(INPUT_POST, 'name',    FILTER_SANITIZE_SPECIAL_CHARS));
$email    = trim(filter_input(INPUT_POST, 'email',   FILTER_SANITIZE_EMAIL));
$phone    = trim(filter_input(INPUT_POST, 'phone',   FILTER_SANITIZE_SPECIAL_CHARS));
$city     = trim(filter_input(INPUT_POST, 'city',    FILTER_SANITIZE_SPECIAL_CHARS));
$role     = trim(filter_input(INPUT_POST, 'role',    FILTER_SANITIZE_SPECIAL_CHARS));
$password = $_POST['password']         ?? '';
$confirm  = $_POST['confirm_password'] ?? '';

// Save old values for repopulation
$_SESSION['reg_old'] = compact('name', 'email', 'phone', 'city', 'role');

// ── Validate ─────────────────────────────────
$errors = [];

if (strlen($name) < 2)    $errors[] = 'Name must be at least 2 characters.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email address.';
if (strlen($password) < 8) $errors[] = 'Password must be at least 8 characters.';
if ($password !== $confirm) $errors[] = 'Passwords do not match.';
if (!in_array($role, ['user','maid','cook'])) $errors[] = 'Invalid role selected.';

if ($errors) {
    $_SESSION['reg_error'] = implode(' ', $errors);
    header('Location: ../register.php');
    exit;
}

// ── Check duplicate email ─────────────────────
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param('s', $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $_SESSION['reg_error'] = 'This email is already registered. Please login.';
    $stmt->close();
    header('Location: ../register.php');
    exit;
}
$stmt->close();

// ── Hash password & insert ─────────────────────
$hashed = password_hash($password, PASSWORD_BCRYPT);

$stmt = $conn->prepare(
    "INSERT INTO users (name, email, password, role, phone, city) VALUES (?, ?, ?, ?, ?, ?)"
);
$stmt->bind_param('ssssss', $name, $email, $hashed, $role, $phone, $city);

if ($stmt->execute()) {
    $new_id = $stmt->insert_id;
    $stmt->close();

    // Auto-login after registration
    $_SESSION['user_id']   = $new_id;
    $_SESSION['user_name'] = $name;
    $_SESSION['user_email']= $email;
    $_SESSION['user_role'] = $role;

    unset($_SESSION['reg_old']);

    $_SESSION['dash_success'] = "Welcome to Livora, {$name}! Your account has been created.";
    header('Location: ../pages/dashboard.php');
    exit;
} else {
    $stmt->close();
    $_SESSION['reg_error'] = 'Registration failed. Please try again.';
    header('Location: ../register.php');
    exit;
}
