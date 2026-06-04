<?php
// =============================================
// contact.php — Booking / Contact Page
// =============================================
$page_title = 'Contact & Book – Livora';
require_once '../includes/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

$type = $_GET['type'] ?? 'roommate';
$id   = intval($_GET['id'] ?? 0);

if (!in_array($type, ['roommate','maid','cook']) || !$id) {
    header('Location: ../index.php');
    exit;
}

// Fetch listing
$listing = null;
$receiver_id = null;

if ($type === 'roommate') {
    $stmt = $conn->prepare(
        "SELECT r.*, u.name AS provider_name, u.email AS provider_email,
                u.phone AS provider_phone, u.id AS provider_id
         FROM roommates r JOIN users u ON r.user_id = u.id
         WHERE r.id = ?"
    );
} else {
    $stmt = $conn->prepare(
        "SELECT s.*, u.name AS provider_name, u.email AS provider_email,
                u.phone AS provider_phone, u.id AS provider_id
         FROM services s LEFT JOIN users u ON s.user_id = u.id
         WHERE s.id = ?"
    );
}

$stmt->bind_param('i', $id);
$stmt->execute();
$result  = $stmt->get_result();
$listing = $result->fetch_assoc();
$stmt->close();

if (!$listing) {
    header('Location: ../index.php');
    exit;
}

$receiver_id = $listing['provider_id'] ?? null;

$success = $_SESSION['contact_success'] ?? '';
$error   = $_SESSION['contact_error']   ?? '';
unset($_SESSION['contact_success'], $_SESSION['contact_error']);

$base = '../';
require_once '../includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <div class="section-eyebrow mb-2">
            <?= $type === 'roommate' ? '🏠 Roommate' : ($type === 'cook' ? '👨‍🍳 Cook' : '🧹 Maid') ?>
        </div>
        <h1 class="text-white fw-700 mb-2" style="font-family:var(--font-display)">
            Contact & Book
        </h1>
        <p class="mb-0" style="color:rgba(255,255,255,.7)">
            Reach out to <?= htmlspecialchars($listing['provider_name'] ?? $listing['name']) ?>
        </p>
    </div>
</div>

<div class="container py-5">
    <div class="row g-5 justify-content-center">

        <!-- Listing Details -->
        <div class="col-lg-5" data-aos="fade-right">
            <div class="content-card">
                <div class="content-card-header">
                    <span>
                        <?= $type==='roommate' ? '🏠 Room Details' : ($type==='cook' ? '👨‍🍳 Cook Profile' : '🧹 Maid Profile') ?>
                    </span>
                </div>
                <div class="content-card-body">

                    <!-- Big emoji icon -->
                    <div class="text-center py-3"
                         style="background:var(--bg-warm);border-radius:var(--radius-md);margin-bottom:16px;font-size:3.5rem">
                        <?= $type==='roommate' ? '🏠' : ($type==='cook' ? '👨‍🍳' : '🧹') ?>
                    </div>

                    <?php if ($type === 'roommate'): ?>
                    <h5 class="fw-700"><?= htmlspecialchars($listing['title']) ?></h5>
                    <div class="card-meta mb-2"><i class="bi bi-geo-alt text-primary"></i>
                        <?= htmlspecialchars($listing['city']) ?><?= $listing['area'] ? ', '.$listing['area'] : '' ?>
                    </div>
                    <div class="d-flex gap-3 mb-3 flex-wrap">
                        <span class="tag tag-blue">₹<?= number_format($listing['rent']) ?>/mo</span>
                        <span class="tag tag-blue"><?= ucfirst($listing['room_type']) ?></span>
                        <span class="tag <?= $listing['available'] ? 'tag-green' : 'tag-orange' ?>">
                            <?= $listing['available'] ? 'Available' : 'Unavailable' ?>
                        </span>
                    </div>
                    <?php if ($listing['preferences']): ?>
                    <p class="small text-muted"><?= htmlspecialchars($listing['preferences']) ?></p>
                    <?php endif; ?>
                    <?php if ($listing['amenities']): ?>
                    <div class="fw-600 small mb-2">Amenities</div>
                    <div class="d-flex flex-wrap gap-1">
                        <?php foreach (explode(',', $listing['amenities']) as $a): ?>
                        <span class="tag tag-blue"><?= trim($a) ?></span>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>

                    <?php else: ?>
                    <h5 class="fw-700"><?= htmlspecialchars($listing['name']) ?></h5>
                    <div class="card-meta mb-2"><i class="bi bi-geo-alt text-primary"></i>
                        <?= htmlspecialchars($listing['city']) ?><?= $listing['area'] ? ', '.$listing['area'] : '' ?>
                    </div>
                    <div class="d-flex gap-3 mb-3 flex-wrap">
                        <span class="tag <?= $type==='cook' ? 'tag-yellow' : 'tag-purple' ?>">
                            ₹<?= number_format($listing['price']) ?>/<?= str_replace('_',' ',$listing['price_type']) ?>
                        </span>
                        <span class="tag <?= $type==='cook' ? 'tag-yellow' : 'tag-purple' ?>">
                            <?= $listing['experience'] ?> yrs exp
                        </span>
                    </div>
                    <?php if ($listing['description']): ?>
                    <p class="small text-muted"><?= htmlspecialchars($listing['description']) ?></p>
                    <?php endif; ?>
                    <?php if ($listing['skills']): ?>
                    <div class="fw-600 small mb-2">Skills</div>
                    <div class="d-flex flex-wrap gap-1">
                        <?php foreach (explode(',', $listing['skills']) as $sk): ?>
                        <span class="tag <?= $type==='cook' ? 'tag-yellow' : 'tag-purple' ?>"><?= trim($sk) ?></span>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                    <?php if ($listing['availability']): ?>
                    <div class="card-meta mt-2"><i class="bi bi-clock text-primary"></i>
                        <?= htmlspecialchars($listing['availability']) ?>
                    </div>
                    <?php endif; ?>
                    <?php endif; ?>

                    <!-- Provider Info -->
                    <?php if ($listing['provider_name']): ?>
                    <hr class="my-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="testimonial-avatar" style="width:40px;height:40px;font-size:1rem">
                            <?= strtoupper($listing['provider_name'][0]) ?>
                        </div>
                        <div>
                            <div class="fw-600 small"><?= htmlspecialchars($listing['provider_name']) ?></div>
                            <div class="text-muted" style="font-size:.75rem">
                                <i class="bi bi-envelope me-1"></i><?= htmlspecialchars($listing['provider_email'] ?? '') ?>
                            </div>
                            <?php if ($listing['provider_phone']): ?>
                            <div class="text-muted" style="font-size:.75rem">
                                <i class="bi bi-telephone me-1"></i><?= htmlspecialchars($listing['provider_phone']) ?>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="col-lg-5" data-aos="fade-left">
            <div class="content-card">
                <div class="content-card-header">
                    <span><i class="bi bi-chat-dots me-2 text-primary"></i>Send a Request</span>
                </div>
                <div class="content-card-body">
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
                    <div id="bookingAlert" class="flash-alert alert" style="display:none"></div>

                    <?php if (!isset($_SESSION['user_id'])): ?>
                    <div class="text-center py-4">
                        <div style="font-size:3rem">🔒</div>
                        <h6 class="fw-700 mt-2 mb-2">Login Required</h6>
                        <p class="text-muted small mb-3">Please login or register to send a booking request.</p>
                        <a href="../login.php" class="btn btn-primary rounded-pill me-2">Login</a>
                        <a href="../register.php" class="btn btn-outline-primary rounded-pill">Register</a>
                    </div>
                    <?php else: ?>
                    <form id="bookingForm" class="needs-validation" novalidate>
                        <input type="hidden" name="receiver_id"   value="<?= $receiver_id ?>">
                        <input type="hidden" name="service_id"    value="<?= $type !== 'roommate' ? $id : '' ?>">
                        <input type="hidden" name="roommate_id"   value="<?= $type === 'roommate' ? $id : '' ?>">
                        <input type="hidden" name="listing_type"  value="<?= $type ?>">

                        <div class="mb-3">
                            <label class="form-label">Your Name</label>
                            <input type="text" class="form-control"
                                   value="<?= htmlspecialchars($_SESSION['user_name']) ?>" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Contact Email</label>
                            <input type="email" name="contact_email" class="form-control"
                                   value="<?= htmlspecialchars($_SESSION['user_email']) ?>"
                                   placeholder="your@email.com" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Contact Phone</label>
                            <input type="tel" name="contact_phone" class="form-control"
                                   placeholder="+91 98765 43210">
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Your Message</label>
                            <textarea name="message" class="form-control" rows="5"
                                      placeholder="Hi, I'm interested in your <?= $type ?> listing. Could you please provide more details?…"
                                      required minlength="10"></textarea>
                            <div class="invalid-feedback">Please write a message (min 10 characters).</div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 fw-600"
                                id="submitBookingBtn">
                            <i class="bi bi-send me-2"></i>Send Request
                        </button>
                    </form>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Chat section (only if logged in) -->
            <?php if (isset($_SESSION['user_id']) && $receiver_id && $receiver_id != $_SESSION['user_id']): ?>
            <div class="content-card mt-4">
                <div class="content-card-header">
                    <span><i class="bi bi-chat me-2 text-primary"></i>Quick Message</span>
                </div>
                <div class="content-card-body">
                    <?php
                    $uid = $_SESSION['user_id'];
                    $rid = intval($receiver_id);
                    $msgs = mysqli_query($conn,
                        "SELECT m.*, u.name AS sender_name
                         FROM messages m JOIN users u ON m.sender_id = u.id
                         WHERE (m.sender_id = $uid AND m.receiver_id = $rid)
                            OR (m.sender_id = $rid AND m.receiver_id = $uid)
                         ORDER BY m.created_at ASC LIMIT 30");
                    ?>
                    <div class="chat-container mb-3">
                        <?php if (mysqli_num_rows($msgs) === 0): ?>
                        <div class="text-center text-muted small py-4">
                            No messages yet. Start the conversation!
                        </div>
                        <?php endif; ?>
                        <?php while ($m = mysqli_fetch_assoc($msgs)): ?>
                        <div class="chat-msg <?= $m['sender_id'] == $uid ? 'sent' : 'received' ?>">
                            <div><?= htmlspecialchars($m['message']) ?></div>
                            <div class="chat-msg-time">
                                <?= $m['sender_name'] ?> · <?= date('d M, h:i A', strtotime($m['created_at'])) ?>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    </div>
                    <form id="chatForm">
                        <input type="hidden" name="receiver_id" value="<?= $receiver_id ?>">
                        <div class="input-group">
                            <input type="text" name="message" class="form-control"
                                   placeholder="Type a message…" required>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-send"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            <?php endif; ?>
        </div>

    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
