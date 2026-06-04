<?php
// =============================================
// send_booking.php — AJAX Booking Handler
// =============================================
header('Content-Type: application/json');

require_once '../includes/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please login to send a booking request.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

$sender_id     = $_SESSION['user_id'];
$receiver_id   = intval($_POST['receiver_id']   ?? 0);
$service_id    = intval($_POST['service_id']    ?? 0) ?: null;
$roommate_id   = intval($_POST['roommate_id']   ?? 0) ?: null;
$message       = trim(filter_input(INPUT_POST, 'message',       FILTER_SANITIZE_SPECIAL_CHARS));
$contact_email = trim(filter_input(INPUT_POST, 'contact_email', FILTER_SANITIZE_EMAIL));
$contact_phone = trim(filter_input(INPUT_POST, 'contact_phone', FILTER_SANITIZE_SPECIAL_CHARS));

// Validate
if (strlen($message) < 10) {
    echo json_encode(['success' => false, 'message' => 'Message must be at least 10 characters.']);
    exit;
}

if (!filter_var($contact_email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Please enter a valid contact email.']);
    exit;
}

// Prevent self-booking
if ($receiver_id && $receiver_id === $sender_id) {
    echo json_encode(['success' => false, 'message' => 'You cannot book your own listing.']);
    exit;
}

// Insert booking
$stmt = $conn->prepare(
    "INSERT INTO bookings (sender_id, receiver_id, service_id, roommate_id, message, contact_email, contact_phone)
     VALUES (?, ?, ?, ?, ?, ?, ?)"
);
$stmt->bind_param('iiissss',
    $sender_id, $receiver_id, $service_id, $roommate_id, $message, $contact_email, $contact_phone
);

if ($stmt->execute()) {
    $stmt->close();
    echo json_encode([
        'success' => true,
        'message' => '✅ Your request has been sent! The provider will contact you shortly.'
    ]);
} else {
    $stmt->close();
    echo json_encode([
        'success' => false,
        'message' => 'Failed to send request. Please try again.'
    ]);
}
