<?php
// =============================================
// messages.php — Inbox & Chat Page
// =============================================
$page_title = 'Messages – Livora';
require_once '../includes/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Active chat partner
$chat_with = intval($_GET['with'] ?? 0);

// Get all conversation partners (distinct people this user has chatted with)
$conversations = mysqli_query($conn,
    "SELECT DISTINCT
        CASE WHEN m.sender_id = $user_id THEN m.receiver_id ELSE m.sender_id END AS partner_id,
        u.name AS partner_name,
        u.role AS partner_role,
        (SELECT mm.message FROM messages mm
         WHERE (mm.sender_id=m.sender_id AND mm.receiver_id=m.receiver_id)
            OR (mm.sender_id=m.receiver_id AND mm.receiver_id=m.sender_id)
         ORDER BY mm.created_at DESC LIMIT 1) AS last_msg,
        (SELECT mm.created_at FROM messages mm
         WHERE (mm.sender_id=m.sender_id AND mm.receiver_id=m.receiver_id)
            OR (mm.sender_id=m.receiver_id AND mm.receiver_id=m.sender_id)
         ORDER BY mm.created_at DESC LIMIT 1) AS last_time,
        (SELECT COUNT(*) FROM messages mm
         WHERE mm.sender_id != $user_id AND mm.receiver_id = $user_id AND mm.is_read=0
           AND mm.sender_id = CASE WHEN m.sender_id=$user_id THEN m.receiver_id ELSE m.sender_id END
        ) AS unread_count
     FROM messages m
     JOIN users u ON u.id = CASE WHEN m.sender_id=$user_id THEN m.receiver_id ELSE m.sender_id END
     WHERE m.sender_id = $user_id OR m.receiver_id = $user_id
     ORDER BY last_time DESC"
);

// If chat_with is set, get that user's info and chat history
$chat_partner = null;
$chat_messages = [];

if ($chat_with) {
    $stmt = $conn->prepare("SELECT id, name, role, city FROM users WHERE id = ?");
    $stmt->bind_param('i', $chat_with);
    $stmt->execute();
    $chat_partner = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($chat_partner) {
        // Mark messages as read
        $conn->prepare("UPDATE messages SET is_read=1 WHERE sender_id=? AND receiver_id=?")
             ->execute() ?: null;
        $mark = $conn->prepare("UPDATE messages SET is_read=1 WHERE sender_id=? AND receiver_id=?");
        $mark->bind_param('ii', $chat_with, $user_id);
        $mark->execute();
        $mark->close();

        // Fetch chat history
        $stmt2 = $conn->prepare(
            "SELECT m.*, u.name AS sender_name
             FROM messages m JOIN users u ON m.sender_id = u.id
             WHERE (m.sender_id=? AND m.receiver_id=?)
                OR (m.sender_id=? AND m.receiver_id=?)
             ORDER BY m.created_at ASC LIMIT 100"
        );
        $stmt2->bind_param('iiii', $user_id, $chat_with, $chat_with, $user_id);
        $stmt2->execute();
        $result2 = $stmt2->get_result();
        while ($msg = $result2->fetch_assoc()) $chat_messages[] = $msg;
        $stmt2->close();
    }
}

$base = '../';
require_once '../includes/header.php';
?>

<div class="page-header" style="padding:40px 0 30px">
    <div class="container">
        <h1 class="text-white fw-700 mb-0" style="font-family:var(--font-display)">
            <i class="bi bi-chat-dots me-2"></i>Messages
        </h1>
    </div>
</div>

<div class="container py-4">
    <div class="row g-0" style="border:1.5px solid var(--border);border-radius:var(--radius-lg);overflow:hidden;background:white;min-height:520px">

        <!-- ===== CONVERSATIONS LIST ===== -->
        <div class="col-lg-4" style="border-right:1.5px solid var(--border)">
            <div class="p-3 border-bottom">
                <h6 class="fw-700 mb-0">Conversations</h6>
            </div>
            <?php if (mysqli_num_rows($conversations) > 0): ?>
            <div style="overflow-y:auto;max-height:480px">
                <?php while ($conv = mysqli_fetch_assoc($conversations)): ?>
                <?php $is_active = $chat_with == $conv['partner_id']; ?>
                <a href="messages.php?with=<?= $conv['partner_id'] ?>"
                   class="d-flex align-items-start gap-3 p-3 text-decoration-none"
                   style="border-bottom:1px solid var(--border);
                          background:<?= $is_active ? 'var(--primary-light)' : 'white' ?>;
                          transition:var(--transition)"
                   onmouseover="if(!<?= $is_active?1:0 ?>)this.style.background='var(--bg-warm)'"
                   onmouseout="if(!<?= $is_active?1:0 ?>)this.style.background='white'">

                    <div class="testimonial-avatar flex-shrink-0" style="width:42px;height:42px;font-size:1rem">
                        <?= strtoupper($conv['partner_name'][0]) ?>
                    </div>
                    <div class="flex-grow-1 overflow-hidden">
                        <div class="d-flex justify-content-between align-items-baseline">
                            <span class="fw-600 small"><?= htmlspecialchars($conv['partner_name']) ?></span>
                            <span class="text-muted" style="font-size:.68rem">
                                <?= $conv['last_time'] ? date('d M', strtotime($conv['last_time'])) : '' ?>
                            </span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-1">
                            <p class="mb-0 text-muted text-truncate small" style="font-size:.78rem;max-width:160px">
                                <?= htmlspecialchars($conv['last_msg'] ?? '') ?>
                            </p>
                            <?php if ($conv['unread_count'] > 0): ?>
                            <span class="badge bg-danger rounded-pill ms-1" style="font-size:.65rem">
                                <?= $conv['unread_count'] ?>
                            </span>
                            <?php endif; ?>
                        </div>
                        <span class="badge-role badge-<?= $conv['partner_role'] ?> mt-1">
                            <?= ucfirst($conv['partner_role']) ?>
                        </span>
                    </div>
                </a>
                <?php endwhile; ?>
            </div>
            <?php else: ?>
            <div class="p-4 text-center text-muted small">
                <i class="bi bi-chat-x d-block fs-3 mb-2 text-muted"></i>
                No conversations yet.<br>
                Contact a roommate, maid, or cook to start chatting.
            </div>
            <?php endif; ?>
        </div>

        <!-- ===== CHAT WINDOW ===== -->
        <div class="col-lg-8 d-flex flex-column">
            <?php if ($chat_partner): ?>
            <!-- Chat header -->
            <div class="p-3 border-bottom d-flex align-items-center gap-3"
                 style="background:var(--bg-warm)">
                <div class="testimonial-avatar" style="width:42px;height:42px;font-size:1rem">
                    <?= strtoupper($chat_partner['name'][0]) ?>
                </div>
                <div>
                    <div class="fw-700 small"><?= htmlspecialchars($chat_partner['name']) ?></div>
                    <div style="font-size:.75rem">
                        <span class="badge-role badge-<?= $chat_partner['role'] ?>"><?= ucfirst($chat_partner['role']) ?></span>
                        <?php if ($chat_partner['city']): ?>
                        <span class="text-muted ms-1">
                            <i class="bi bi-geo-alt"></i><?= htmlspecialchars($chat_partner['city']) ?>
                        </span>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="ms-auto">
                    <span class="live-dot me-1"></span>
                    <span class="text-muted" style="font-size:.75rem">Active</span>
                </div>
            </div>

            <!-- Messages -->
            <div class="chat-container flex-grow-1 p-3" id="chatBox"
                 style="height:340px;max-height:340px">
                <?php if (empty($chat_messages)): ?>
                <div class="text-center text-muted small py-4">
                    <i class="bi bi-chat-dots d-block fs-3 mb-2"></i>
                    No messages yet. Say hello!
                </div>
                <?php endif; ?>
                <?php foreach ($chat_messages as $msg): ?>
                <div class="chat-msg <?= $msg['sender_id'] == $user_id ? 'sent' : 'received' ?>">
                    <div><?= htmlspecialchars($msg['message']) ?></div>
                    <div class="chat-msg-time">
                        <?= htmlspecialchars($msg['sender_name']) ?> ·
                        <?= date('d M, h:i A', strtotime($msg['created_at'])) ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Message Input -->
            <div class="p-3 border-top">
                <form id="chatForm" class="d-flex gap-2">
                    <input type="hidden" name="receiver_id" value="<?= $chat_partner['id'] ?>">
                    <input type="text" name="message" class="form-control rounded-pill"
                           placeholder="Type a message…" autocomplete="off" required>
                    <button type="submit" class="btn btn-primary rounded-pill px-3">
                        <i class="bi bi-send"></i>
                    </button>
                </form>
            </div>

            <?php else: ?>
            <div class="d-flex flex-column align-items-center justify-content-center h-100 text-muted py-5">
                <div style="font-size:4rem">💬</div>
                <h6 class="fw-700 mt-3 mb-1">Select a Conversation</h6>
                <p class="small text-center px-4 mb-4">
                    Choose a conversation from the left, or find a listing and start chatting.
                </p>
                <div class="d-flex gap-2">
                    <a href="roommate.php" class="btn btn-outline-primary btn-sm rounded-pill">
                        Find Roommates
                    </a>
                    <a href="maid.php" class="btn btn-outline-primary btn-sm rounded-pill">
                        Find Help
                    </a>
                </div>
            </div>
            <?php endif; ?>
        </div>

    </div>
</div>

<script>
// Override the global chatForm handler to scroll #chatBox instead
document.addEventListener('DOMContentLoaded', function () {
    const chatBox = document.getElementById('chatBox');
    if (chatBox) chatBox.scrollTop = chatBox.scrollHeight;

    const chatForm = document.getElementById('chatForm');
    if (!chatForm) return;

    chatForm.addEventListener('submit', async function (e) {
        e.preventDefault();
        const input    = this.querySelector('input[name="message"]');
        const receiver = this.querySelector('input[name="receiver_id"]').value;
        const msg      = input.value.trim();
        if (!msg) return;

        const fd = new FormData();
        fd.append('message', msg);
        fd.append('receiver_id', receiver);

        const res  = await fetch('../backend/send_message.php', { method: 'POST', body: fd });
        const data = await res.json();

        if (data.success) {
            const div = document.createElement('div');
            div.className = 'chat-msg sent';
            div.innerHTML = `<div>${msg.replace(/</g,'&lt;')}</div>
                             <div class="chat-msg-time">You · ${data.timestamp}</div>`;
            chatBox.appendChild(div);
            chatBox.scrollTop = chatBox.scrollHeight;
            input.value = '';
        }
    });
});
</script>

<?php require_once '../includes/footer.php'; ?>
