<?php
// =============================================
// dashboard.php — User Dashboard
// =============================================
$page_title = 'Dashboard – Livora';
require_once '../includes/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

$user_id   = $_SESSION['user_id'];
$user_role = $_SESSION['user_role'];

$success = $_SESSION['dash_success'] ?? '';
$error   = $_SESSION['dash_error']   ?? '';
unset($_SESSION['dash_success'], $_SESSION['dash_error']);

// Fetch stats
$rooms_count = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) as c FROM roommates WHERE user_id = $user_id"))['c'];
$services_count = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) as c FROM services WHERE user_id = $user_id"))['c'];
$bookings_sent = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) as c FROM bookings WHERE sender_id = $user_id"))['c'];
$bookings_received = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) as c FROM bookings WHERE receiver_id = $user_id"))['c'];
$unread_msgs = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) as c FROM messages WHERE receiver_id = $user_id AND is_read = 0"))['c'];

// Fetch user's own listings
$my_rooms = mysqli_query($conn,
    "SELECT * FROM roommates WHERE user_id = $user_id ORDER BY created_at DESC LIMIT 5");
$my_services = mysqli_query($conn,
    "SELECT * FROM services WHERE user_id = $user_id ORDER BY created_at DESC LIMIT 5");

// Fetch recent bookings (received by this user)
$received_bookings = mysqli_query($conn,
    "SELECT b.*, u.name AS sender_name, u.email AS sender_email
     FROM bookings b JOIN users u ON b.sender_id = u.id
     WHERE b.receiver_id = $user_id
     ORDER BY b.created_at DESC LIMIT 5");

// Fetch recent messages
$recent_messages = mysqli_query($conn,
    "SELECT m.*, u.name AS sender_name FROM messages m
     JOIN users u ON m.sender_id = u.id
     WHERE m.receiver_id = $user_id
     ORDER BY m.created_at DESC LIMIT 5");

// RECOMMENDATION ENGINE — find matching services/rooms for current user
$user_info = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT * FROM users WHERE id = $user_id"));

$recommended = [];
if ($user_role === 'user' && $user_info['city']) {
    $city = $conn->real_escape_string($user_info['city']);
    $recs = mysqli_query($conn,
        "SELECT 'roommate' AS rec_type, title AS name, city, rent AS price
         FROM roommates WHERE city LIKE '%$city%' AND available=1 AND user_id != $user_id
         UNION
         SELECT type AS rec_type, name, city, price
         FROM services WHERE city LIKE '%$city%'
         LIMIT 4");
    while ($r = mysqli_fetch_assoc($recs)) $recommended[] = $r;
}

$base = '../';
require_once '../includes/header.php';
?>

<div class="d-flex" style="min-height:calc(100vh - 62px)">

    <!-- ===== SIDEBAR ===== -->
    <div class="dashboard-sidebar d-none d-lg-flex flex-column" style="width:240px;min-width:240px">
        <div class="sidebar-brand">
            <div class="text-white fw-600 small mb-1"><?= htmlspecialchars($user_info['name']) ?></div>
            <div class="small" style="color:rgba(255,255,255,.4)">
                <span class="badge-role badge-<?= $user_role ?>"><?= ucfirst($user_role) ?></span>
                <?= htmlspecialchars($user_info['city'] ?? '') ?>
            </div>
        </div>

        <nav class="flex-grow-1">
            <a href="dashboard.php"        class="sidebar-link active"><i class="bi bi-grid"></i>Dashboard</a>
            <a href="roommate.php"         class="sidebar-link"><i class="bi bi-people"></i>Roommates</a>
            <a href="maid.php"             class="sidebar-link"><i class="bi bi-stars"></i>Maids</a>
            <a href="cook.php"             class="sidebar-link"><i class="bi bi-cup-hot"></i>Cooks</a>
            <hr style="border-color:rgba(255,255,255,.1);margin:8px 20px">
            <a href="profile.php"          class="sidebar-link"><i class="bi bi-person"></i>My Profile</a>
            <a href="../backend/add_listing.php?type=roommate"
                                           class="sidebar-link"><i class="bi bi-plus-circle"></i>Add Room</a>
            <?php if (in_array($user_role, ['maid','cook'])): ?>
            <a href="../backend/add_listing.php?type=service"
                                           class="sidebar-link"><i class="bi bi-briefcase"></i>My Service</a>
            <?php endif; ?>
            <a href="messages.php"         class="sidebar-link">
                <i class="bi bi-chat"></i>Messages
                <?php if ($unread_msgs > 0): ?>
                <span class="badge bg-danger ms-auto"><?= $unread_msgs ?></span>
                <?php endif; ?>
            </a>
        </nav>

        <div class="px-3 pb-3">
            <a href="../backend/logout.php" class="sidebar-link text-danger">
                <i class="bi bi-box-arrow-right"></i>Logout
            </a>
        </div>
    </div>

    <!-- ===== MAIN CONTENT ===== -->
    <div class="dashboard-content flex-grow-1">

        <!-- Alerts -->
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

        <!-- Page header -->
        <div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-3">
            <div>
                <h4 class="fw-700 mb-1" style="font-family:var(--font-display)">
                    Welcome back, <?= htmlspecialchars(explode(' ', $user_info['name'])[0]) ?>! 👋
                </h4>
                <p class="text-muted small mb-0">Here's what's happening with your account today.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="../backend/add_listing.php?type=roommate"
                   class="btn btn-outline-primary rounded-pill btn-sm">
                    <i class="bi bi-plus me-1"></i>Add Room
                </a>
                <?php if (in_array($user_role, ['maid','cook'])): ?>
                <a href="../backend/add_listing.php?type=service"
                   class="btn btn-primary rounded-pill btn-sm">
                    <i class="bi bi-plus me-1"></i>Add Service
                </a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Stat Cards -->
        <div class="row g-3 mb-4">
            <?php
            $stats = [
                ['Rooms Posted',       $rooms_count,       'bi-house',          'icon-blue'],
                ['Services Listed',    $services_count,    'bi-briefcase',       'icon-purple'],
                ['Requests Sent',      $bookings_sent,     'bi-send',            'icon-orange'],
                ['Requests Received',  $bookings_received, 'bi-inbox',           'icon-green'],
            ];
            foreach ($stats as [$label, $val, $icon, $ic]):
            ?>
            <div class="col-6 col-xl-3">
                <div class="dash-stat-card">
                    <div class="dash-stat-icon <?= $ic ?>">
                        <i class="bi <?= $icon ?>"></i>
                    </div>
                    <div>
                        <div class="dash-stat-num"><?= $val ?></div>
                        <div class="dash-stat-label"><?= $label ?></div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="row g-4">

            <!-- My Room Listings -->
            <div class="col-lg-6">
                <div class="content-card">
                    <div class="content-card-header">
                        <span><i class="bi bi-house me-2 text-primary"></i>My Room Listings</span>
                        <a href="../backend/add_listing.php?type=roommate"
                           class="btn btn-primary btn-sm rounded-pill">+ Add</a>
                    </div>
                    <div class="content-card-body p-0">
                        <?php if (mysqli_num_rows($my_rooms) > 0): ?>
                        <table class="table livora-table mb-0">
                            <thead><tr><th>Title</th><th>City</th><th>Rent</th><th>Action</th></tr></thead>
                            <tbody>
                            <?php while ($r = mysqli_fetch_assoc($my_rooms)): ?>
                            <tr>
                                <td class="fw-500"><?= htmlspecialchars(substr($r['title'],0,28)) ?>…</td>
                                <td><?= htmlspecialchars($r['city']) ?></td>
                                <td class="text-primary fw-600">₹<?= number_format($r['rent']) ?></td>
                                <td>
                                    <a href="../backend/edit_listing.php?type=roommate&id=<?= $r['id'] ?>"
                                       class="btn btn-xs btn-outline-primary me-1" style="font-size:.72rem;padding:2px 8px">Edit</a>
                                    <a href="../backend/delete_listing.php?type=roommate&id=<?= $r['id'] ?>"
                                       class="btn-delete btn btn-xs btn-outline-danger" style="font-size:.72rem;padding:2px 8px">Del</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                            </tbody>
                        </table>
                        <?php else: ?>
                        <div class="p-4 text-center text-muted small">
                            <i class="bi bi-house-x d-block fs-3 mb-2"></i>
                            No room listings yet.
                            <a href="../backend/add_listing.php?type=roommate">Post one now</a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- My Services -->
            <div class="col-lg-6">
                <div class="content-card">
                    <div class="content-card-header">
                        <span><i class="bi bi-briefcase me-2 text-primary"></i>My Services</span>
                        <?php if (in_array($user_role, ['maid','cook'])): ?>
                        <a href="../backend/add_listing.php?type=service"
                           class="btn btn-primary btn-sm rounded-pill">+ Add</a>
                        <?php endif; ?>
                    </div>
                    <div class="content-card-body p-0">
                        <?php if (mysqli_num_rows($my_services) > 0): ?>
                        <table class="table livora-table mb-0">
                            <thead><tr><th>Name</th><th>Type</th><th>Price</th><th>Action</th></tr></thead>
                            <tbody>
                            <?php while ($s = mysqli_fetch_assoc($my_services)): ?>
                            <tr>
                                <td class="fw-500"><?= htmlspecialchars($s['name']) ?></td>
                                <td><span class="tag <?= $s['type']==='cook' ? 'tag-yellow' : 'tag-purple' ?>"><?= ucfirst($s['type']) ?></span></td>
                                <td class="text-primary fw-600">₹<?= number_format($s['price']) ?></td>
                                <td>
                                    <a href="../backend/edit_listing.php?type=service&id=<?= $s['id'] ?>"
                                       class="btn btn-xs btn-outline-primary me-1" style="font-size:.72rem;padding:2px 8px">Edit</a>
                                    <a href="../backend/delete_listing.php?type=service&id=<?= $s['id'] ?>"
                                       class="btn-delete btn btn-xs btn-outline-danger" style="font-size:.72rem;padding:2px 8px">Del</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                            </tbody>
                        </table>
                        <?php else: ?>
                        <div class="p-4 text-center text-muted small">
                            <i class="bi bi-briefcase d-block fs-3 mb-2"></i>
                            <?php if (in_array($user_role, ['maid','cook'])): ?>
                            No services listed yet. <a href="../backend/add_listing.php?type=service">Add yours</a>
                            <?php else: ?>
                            Register as Maid or Cook to list services.
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Recent Bookings Received -->
            <div class="col-lg-8">
                <div class="content-card">
                    <div class="content-card-header">
                        <span><i class="bi bi-inbox me-2 text-primary"></i>Booking Requests Received</span>
                    </div>
                    <div class="content-card-body p-0">
                        <?php if (mysqli_num_rows($received_bookings) > 0): ?>
                        <table class="table livora-table mb-0">
                            <thead><tr><th>From</th><th>Message</th><th>Status</th><th>Date</th></tr></thead>
                            <tbody>
                            <?php while ($b = mysqli_fetch_assoc($received_bookings)): ?>
                            <tr>
                                <td class="fw-500"><?= htmlspecialchars($b['sender_name']) ?></td>
                                <td class="text-muted small"><?= htmlspecialchars(substr($b['message'],0,45)) ?>…</td>
                                <td>
                                    <?php
                                    $sc = ['pending'=>'warning','accepted'=>'success','rejected'=>'danger','completed'=>'info'];
                                    $st = $b['status'];
                                    ?>
                                    <span class="badge bg-<?= $sc[$st] ?? 'secondary' ?>"><?= ucfirst($st) ?></span>
                                </td>
                                <td class="text-muted small"><?= date('d M', strtotime($b['created_at'])) ?></td>
                            </tr>
                            <?php endwhile; ?>
                            </tbody>
                        </table>
                        <?php else: ?>
                        <div class="p-4 text-center text-muted small">
                            <i class="bi bi-inbox d-block fs-3 mb-2"></i>
                            No booking requests yet.
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Recommendations -->
            <div class="col-lg-4">
                <div class="content-card">
                    <div class="content-card-header">
                        <span><i class="bi bi-magic me-2 text-primary"></i>For You</span>
                    </div>
                    <div class="content-card-body">
                        <?php if (!empty($recommended)): ?>
                        <?php foreach ($recommended as $rec): ?>
                        <div class="d-flex align-items-start gap-2 mb-3 pb-3" style="border-bottom:1px solid var(--border)">
                            <div class="flex-shrink-0" style="font-size:1.3rem">
                                <?= $rec['rec_type'] === 'roommate' ? '🏠' : ($rec['rec_type'] === 'cook' ? '👨‍🍳' : '🧹') ?>
                            </div>
                            <div class="small">
                                <div class="fw-600"><?= htmlspecialchars(substr($rec['name'],0,28)) ?></div>
                                <div class="text-muted"><?= htmlspecialchars($rec['city']) ?></div>
                                <div class="text-primary fw-600">₹<?= number_format($rec['price']) ?></div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <?php else: ?>
                        <div class="text-center text-muted small py-2">
                            <i class="bi bi-magic fs-3 d-block mb-2 text-muted"></i>
                            Update your city in profile to see recommendations.
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        </div><!-- /row -->
    </div><!-- /dashboard-content -->
</div>

<?php require_once '../includes/footer.php'; ?>
