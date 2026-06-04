<?php
// =============================================
// delete_listing.php — Delete Room or Service
// (Ownership verified before deletion)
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
    $_SESSION['dash_error'] = 'Invalid delete request.';
    header('Location: ../pages/dashboard.php');
    exit;
}

if ($type === 'roommate') {
    // Verify ownership
    $check = $conn->prepare("SELECT id FROM roommates WHERE id = ? AND user_id = ?");
    $check->bind_param('ii', $id, $user_id);
    $check->execute();
    $check->store_result();

    if ($check->num_rows === 0) {
        $check->close();
        $_SESSION['dash_error'] = 'You do not have permission to delete this listing.';
        header('Location: ../pages/dashboard.php');
        exit;
    }
    $check->close();

    $stmt = $conn->prepare("DELETE FROM roommates WHERE id = ? AND user_id = ?");
    $stmt->bind_param('ii', $id, $user_id);

} else {
    $check = $conn->prepare("SELECT id FROM services WHERE id = ? AND user_id = ?");
    $check->bind_param('ii', $id, $user_id);
    $check->execute();
    $check->store_result();

    if ($check->num_rows === 0) {
        $check->close();
        $_SESSION['dash_error'] = 'You do not have permission to delete this service.';
        header('Location: ../pages/dashboard.php');
        exit;
    }
    $check->close();

    $stmt = $conn->prepare("DELETE FROM services WHERE id = ? AND user_id = ?");
    $stmt->bind_param('ii', $id, $user_id);
}

if ($stmt->execute() && $stmt->affected_rows > 0) {
    $stmt->close();
    $_SESSION['dash_success'] = ucfirst($type) . ' listing deleted successfully.';
} else {
    $stmt->close();
    $_SESSION['dash_error'] = 'Delete failed. Please try again.';
}

header('Location: ../pages/dashboard.php');
exit;
