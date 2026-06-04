<?php
// =============================================
// logout.php — Session Logout
// =============================================
if (session_status() === PHP_SESSION_NONE) session_start();
$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $p = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
}
session_destroy();

// Clear remember cookie
if (isset($_COOKIE['livora_remember'])) {
    setcookie('livora_remember', '', time() - 3600, '/');
}

header('Location: ../login.php');
exit;
