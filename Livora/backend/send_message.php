<?php
// =============================================
// send_message.php — AJAX Chat Message Sender
// =============================================
header('Content-Type: application/json');

require_once '../includes/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
    exit;
}

$sender_id   = $_SESSION['user_id'];
$receiver_id = intval($_POST['receiver_id'] ?? 0);
$message     = trim(filter_input(INPUT_POST, 'message', FILTER_SANITIZE_SPECIAL_CHARS));

if (!$receiver_id) {
    echo json_encode(['success' => false, 'message' => 'Receiver not specified.']);
    exit;
}

if (strlen($message) < 1 || strlen($message) > 1000) {
    echo json_encode(['success' => false, 'message' => 'Message must be 1–1000 characters.']);
    exit;
}

if ($receiver_id === $sender_id) {
    echo json_encode(['success' => false, 'message' => 'Cannot message yourself.']);
    exit;
}

// Verify receiver exists
$check = $conn->prepare("SELECT id FROM users WHERE id = ?");
$check->bind_param('i', $receiver_id);
$check->execute();
$check->store_result();
if ($check->num_rows === 0) {
    $check->close();
    echo json_encode(['success' => false, 'message' => 'Receiver not found.']);
    exit;
}
$check->close();

// Insert message
$stmt = $conn->prepare(
    "INSERT INTO messages (sender_id, receiver_id, message) VALUES (?, ?, ?)"
);
$stmt->bind_param('iis', $sender_id, $receiver_id, $message);

if ($stmt->execute()) {
    $stmt->close();
    echo json_encode([
        'success'   => true,
        'message'   => 'Message sent.',
        'timestamp' => date('d M, h:i A')
    ]);
} else {
    $stmt->close();
    echo json_encode(['success' => false, 'message' => 'Failed to send message.']);
}
