<?php
// =============================================
// roommate.php — Roommate Listings Page
// =============================================
$page_title = 'Find Roommates – Livora';
require_once '../includes/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

// ── Filters ───────────────────────────────────
$city       = trim($_GET['city']     ?? '');
$budget     = intval($_GET['budget'] ?? 0);
$room_type  = trim($_GET['room_type']?? '');
$gender     = trim($_GET['gender']   ?? '');
$sort       = trim($_GET['sort']     ?? 'newest');

// ── Build Query ───────────────────────────────
$where  = ['r.available = 1'];
$params = [];
$types  = '';

if ($city) {
    $where[] = '(r.city LIKE ? OR r.area LIKE ?)';
    $params[] = "%$city%";
    $params[] = "%$city%";
    $types   .= 'ss';
}
if ($budget > 0) {
    $where[] = 'r.rent <= ?';
    $params[] = $budget;
    $types   .= 'i';
}
if ($room_type) {
    $where[] = 'r.room_type = ?';
    $params[] = $room_type;
    $types   .= 's';
}
if ($gender) {
    $where[] = '(r.gender_pref = ? OR r.gender_pref = "any")';
    $params[] = $gender;
    $types   .= 's';
}

$order_by = match($sort) {
    'price_asc'  => 'r.rent ASC',
    'price_desc' => 'r.rent DESC',
    default      => 'r.created_at DESC'
};

$sql = "SELECT r.*, u.name AS owner, u.phone AS owner_phone
        FROM roommates r JOIN users u ON r.user_id = u.id
        WHERE " . implode(' AND ', $where) .
        " ORDER BY $order_by";

$stmt = $conn->prepare($sql);
if ($params) $stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();

// Distinct cities for filter dropdown
$cities_res = mysqli_query($conn, "SELECT DISTINCT city FROM roommates ORDER BY city");

$base = '../';
require_once '../includes/header.php';
?>

<!-- ===== PAGE HEADER ===== -->
<div class="page-header">
    <div class="container">
        <div class="section-eyebrow mb-2"><i class="bi bi-house me-1"></i>Roommates</div>
        <h1 class="text-white fw-700 mb-2" style="font-family:var(--font-display)">Find Your Roommate</h1>
        <p class="mb-0" style="color:rgba(255,255,255,.7)">
            Browse <?= $result->num_rows ?> verified room listings across India
        </p>
    </div>
</div>

<div class="container py-5">
    <div class="row g-4">

        <!-- ===== FILTER SIDEBAR ===== -->
        <div class="col-lg-3">
            <div class="filter-sidebar">
                <form method="GET" id="filterForm">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="fw-700 small">Filters</span>
                        <a href="roommate.php" class="text-primary small">Clear All</a>
                    </div>

                    <div class="filter-heading">City</div>
                    <input type="text" name="city" class="form-control form-control-sm mb-1"
                           placeholder="Search city…" value="<?= htmlspecialchars($city) ?>">

                    <div class="filter-heading">Max Budget</div>
                    <div class="d-flex justify-content-between small text-muted mb-1">
                        <span>₹0</span>
                        <span id="priceDisplay">₹<?= $budget > 0 ? number_format($budget) : '50,000' ?></span>
                    </div>
                    <input type="range" class="form-range" id="priceRange" name="budget"
                           min="2000" max="50000" step="500"
                           value="<?= $budget > 0 ? $budget : 50000 ?>">

                    <div class="filter-heading">Room Type</div>
                    <?php
                    $rtypes = ['private'=>'Private Room','shared'=>'Shared Room','studio'=>'Studio','1bhk'=>'1 BHK','2bhk'=>'2 BHK','3bhk'=>'3 BHK'];
                    foreach ($rtypes as $v => $l):
                    ?>
                    <div class="form-check mb-1">
                        <input class="form-check-input" type="radio" name="room_type"
                               value="<?= $v ?>" id="rt_<?= $v ?>"
                               <?= $room_type === $v ? 'checked' : '' ?>>
                        <label class="form-check-label small" for="rt_<?= $v ?>"><?= $l ?></label>
                    </div>
                    <?php endforeach; ?>

                    <div class="filter-heading mt-2">Gender Preference</div>
                    <?php foreach (['male'=>'Male','female'=>'Female','any'=>'Any'] as $v => $l): ?>
                    <div class="form-check mb-1">
                        <input class="form-check-input" type="radio" name="gender"
                               value="<?= $v ?>" id="g_<?= $v ?>"
                               <?= $gender === $v ? 'checked' : '' ?>>
                        <label class="form-check-label small" for="g_<?= $v ?>"><?= $l ?></label>
                    </div>
                    <?php endforeach; ?>

                    <div class="filter-heading">Sort By</div>
                    <select name="sort" class="form-select form-select-sm mb-3">
                        <option value="newest"     <?= $sort==='newest'     ? 'selected':'' ?>>Newest First</option>
                        <option value="price_asc"  <?= $sort==='price_asc'  ? 'selected':'' ?>>Price: Low → High</option>
                        <option value="price_desc" <?= $sort==='price_desc' ? 'selected':'' ?>>Price: High → Low</option>
                    </select>

                    <button type="submit" class="btn btn-primary w-100 rounded-pill btn-sm">
                        <i class="bi bi-funnel me-1"></i>Apply Filters
                    </button>
                </form>
            </div>
        </div>

        <!-- ===== LISTINGS ===== -->
        <div class="col-lg-9">
            <!-- Top bar -->
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                <div class="text-muted small">
                    Showing <strong id="results-count"><?= $result->num_rows ?></strong> room listings
                    <?= $city ? " in <strong>".htmlspecialchars($city)."</strong>" : '' ?>
                </div>
                <?php if (isset($_SESSION['user_id'])): ?>
                <a href="../backend/add_listing.php?type=roommate"
                   class="btn btn-primary btn-sm rounded-pill">
                    <i class="bi bi-plus me-1"></i>Post Your Room
                </a>
                <?php else: ?>
                <a href="../login.php" class="btn btn-outline-primary btn-sm rounded-pill">
                    Login to Post
                </a>
                <?php endif; ?>
            </div>

            <?php if ($result->num_rows > 0): ?>
            <div class="row g-4">
                <?php while ($r = $result->fetch_assoc()): ?>
                <div class="col-md-6 col-xl-4 listing-card-wrap"
                     data-city="<?= strtolower(htmlspecialchars($r['city'])) ?>"
                     data-price="<?= $r['rent'] ?>"
                     data-type="roommate">
                    <div class="listing-card h-100">
                        <div class="card-img-wrap">
                            <img src="<?= !empty($r['image']) ? $r['image'] : '../Images/roommate.jpg' ?>" alt="Roommate" class="card-img">
                            <span class="card-badge badge-roommate">🏠 Roommate</span>
                            <?php if ($r['available']): ?>
                            <span class="position-absolute top-0 end-0 m-2">
                                <span class="tag tag-green" style="font-size:.65rem">Available</span>
                            </span>
                            <?php endif; ?>
                        </div>
                        <div class="card-body-custom">
                            <div class="card-title-custom"><?= htmlspecialchars($r['title']) ?></div>
                            <div class="card-meta">
                                <i class="bi bi-geo-alt"></i>
                                <?= htmlspecialchars($r['city']) ?>
                                <?= $r['area'] ? ', '.htmlspecialchars($r['area']) : '' ?>
                            </div>
                            <div class="card-meta">
                                <i class="bi bi-door-open"></i>
                                <?= ucfirst(str_replace(['private','shared','studio'], ['Private Room','Shared','Studio'], $r['room_type'])) ?>
                            </div>
                            <?php if ($r['gender_pref'] !== 'any'): ?>
                            <div class="card-meta">
                                <i class="bi bi-person-check"></i>
                                <?= ucfirst($r['gender_pref']) ?> preferred
                            </div>
                            <?php endif; ?>
                            <?php if ($r['preferences']): ?>
                            <p class="small text-muted mt-2 mb-0" style="font-size:.78rem;line-height:1.5">
                                <?= htmlspecialchars(substr($r['preferences'],0,80)) ?>…
                            </p>
                            <?php endif; ?>
                            <?php if ($r['amenities']): ?>
                            <div class="d-flex flex-wrap gap-1 mt-2">
                                <?php foreach (array_slice(explode(',', $r['amenities']), 0, 3) as $a): ?>
                                <span class="tag tag-blue"><?= trim($a) ?></span>
                                <?php endforeach; ?>
                            </div>
                            <?php endif; ?>
                            <div class="d-flex justify-content-between align-items-end mt-2">
                                <div class="card-price">₹<?= number_format($r['rent']) ?><small>/mo</small></div>
                                <div class="text-muted small">
                                    <i class="bi bi-person-circle me-1"></i><?= htmlspecialchars($r['owner']) ?>
                                </div>
                            </div>
                            <a href="contact.php?type=roommate&id=<?= $r['id'] ?>"
                               class="btn btn-primary btn-sm w-100 rounded-pill mt-3">
                                <i class="bi bi-chat me-1"></i>Contact Owner
                            </a>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>

            <?php else: ?>
            <div class="text-center py-5">
                <div style="font-size:4rem">🏠</div>
                <h5 class="fw-700 mt-3 mb-2">No rooms found</h5>
                <p class="text-muted">Try adjusting your filters or
                    <a href="roommate.php" class="text-primary">view all listings</a>.
                </p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
