<?php
// =============================================
// cook.php — Cook Services Listings
// =============================================
$page_title = 'Find a Cook – Livora';
require_once '../includes/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

$city   = trim($_GET['city']   ?? '');
$budget = intval($_GET['budget']?? 0);
$sort   = trim($_GET['sort']   ?? 'newest');

$where  = ["s.type = 'cook'"];
$params = [];
$types  = '';

if ($city) {
    $where[] = '(s.city LIKE ? OR s.area LIKE ?)';
    $params[] = "%$city%"; $params[] = "%$city%";
    $types   .= 'ss';
}
if ($budget > 0) {
    $where[] = 's.price <= ?';
    $params[] = $budget;
    $types   .= 'i';
}

$order = match($sort) {
    'price_asc'  => 's.price ASC',
    'price_desc' => 's.price DESC',
    'rating'     => 's.rating DESC',
    default      => 's.created_at DESC'
};

$sql  = "SELECT s.* FROM services s WHERE " . implode(' AND ', $where) . " ORDER BY $order";
$stmt = $conn->prepare($sql);
if ($params) $stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();

$base = '../';
require_once '../includes/header.php';
?>

<div class="page-header" style="background:linear-gradient(135deg,#92400E 0%,#D97706 100%)">
    <div class="container">
        <div class="section-eyebrow mb-2"><i class="bi bi-cup-hot me-1"></i>Cooks</div>
        <h1 class="text-white fw-700 mb-2" style="font-family:var(--font-display)">Find Your Perfect Cook</h1>
        <p class="mb-0" style="color:rgba(255,255,255,.7)">
            <?= $result->num_rows ?> skilled cooks available across India
        </p>
    </div>
</div>

<div class="container py-5">
    <div class="row g-4">

        <!-- Filter Sidebar -->
        <div class="col-lg-3">
            <div class="filter-sidebar">
                <form method="GET">
                    <div class="d-flex justify-content-between mb-3">
                        <span class="fw-700 small">Filters</span>
                        <a href="cook.php" class="text-primary small">Clear All</a>
                    </div>

                    <div class="filter-heading">City</div>
                    <input type="text" name="city" class="form-control form-control-sm mb-2"
                           placeholder="Your city…" value="<?= htmlspecialchars($city) ?>">

                    <div class="filter-heading">Max Budget (₹/month)</div>
                    <div class="d-flex justify-content-between small text-muted mb-1">
                        <span>₹0</span>
                        <span id="priceDisplay">₹<?= $budget>0 ? number_format($budget) : '25,000' ?></span>
                    </div>
                    <input type="range" class="form-range" id="priceRange" name="budget"
                           min="3000" max="25000" step="500"
                           value="<?= $budget>0 ? $budget : 25000 ?>">

                    <div class="filter-heading">Sort By</div>
                    <select name="sort" class="form-select form-select-sm mb-3">
                        <option value="newest"    <?= $sort==='newest'    ?'selected':'' ?>>Newest First</option>
                        <option value="price_asc" <?= $sort==='price_asc' ?'selected':'' ?>>Price: Low → High</option>
                        <option value="rating"    <?= $sort==='rating'    ?'selected':'' ?>>Top Rated</option>
                    </select>

                    <button type="submit" class="btn btn-sm w-100 rounded-pill"
                            style="background:#D97706;border-color:#D97706;color:white">
                        <i class="bi bi-funnel me-1"></i>Apply Filters
                    </button>
                </form>
            </div>
        </div>

        <!-- Listings -->
        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                <div class="text-muted small">
                    <strong><?= $result->num_rows ?></strong> cooks found
                    <?= $city ? " in <strong>".htmlspecialchars($city)."</strong>" : '' ?>
                </div>
                <?php if (isset($_SESSION['user_id']) && $_SESSION['user_role'] === 'cook'): ?>
                <a href="../backend/add_listing.php?type=service"
                   class="btn btn-sm rounded-pill px-3"
                   style="background:#D97706;color:white;border-color:#D97706">
                    <i class="bi bi-plus me-1"></i>List Your Service
                </a>
                <?php endif; ?>
            </div>

            <?php if ($result->num_rows > 0): ?>
            <div class="row g-4">
                <?php while ($s = $result->fetch_assoc()): ?>
                <div class="col-md-6 col-xl-4">
                    <div class="listing-card h-100">
                        <div class="card-img-wrap">
                            <img src="<?= !empty($s['image']) ? $s['image'] : '../Images/cook.jpg' ?>" alt="Cook" class="card-img">
                            <span class="card-badge badge-cook">👨‍🍳 Cook</span>
                        </div>
                        <div class="card-body-custom">
                            <div class="card-title-custom"><?= htmlspecialchars($s['name']) ?></div>
                            <div class="card-meta"><i class="bi bi-geo-alt"></i>
                                <?= htmlspecialchars($s['city']) ?><?= $s['area'] ? ', '.$s['area'] : '' ?>
                            </div>
                            <div class="card-meta"><i class="bi bi-award"></i>
                                <?= $s['experience'] ?> yr<?= $s['experience']!=1?'s':'' ?> experience
                            </div>
                            <?php if ($s['availability']): ?>
                            <div class="card-meta"><i class="bi bi-clock"></i>
                                <?= htmlspecialchars($s['availability']) ?>
                            </div>
                            <?php endif; ?>
                            <?php if ($s['rating'] > 0): ?>
                            <div class="rating-stars mt-1">
                                <?= str_repeat('★', round($s['rating'])) ?>
                                <?= str_repeat('☆', 5-round($s['rating'])) ?>
                                <span class="text-muted small ms-1"><?= $s['rating'] ?></span>
                            </div>
                            <?php endif; ?>
                            <?php if ($s['skills']): ?>
                            <div class="d-flex flex-wrap gap-1 mt-2">
                                <?php foreach (array_slice(explode(',', $s['skills']), 0, 3) as $sk): ?>
                                <span class="tag tag-yellow"><?= trim($sk) ?></span>
                                <?php endforeach; ?>
                            </div>
                            <?php endif; ?>
                            <?php if ($s['description']): ?>
                            <p class="small text-muted mt-2 mb-0" style="font-size:.78rem;line-height:1.5">
                                <?= htmlspecialchars(substr($s['description'],0,90)) ?>…
                            </p>
                            <?php endif; ?>
                            <div class="card-price">₹<?= number_format($s['price']) ?>
                                <small>/<?= str_replace('_',' ',$s['price_type']) ?></small>
                            </div>
                            <a href="contact.php?type=cook&id=<?= $s['id'] ?>"
                               class="btn btn-sm w-100 rounded-pill mt-3"
                               style="background:#D97706;color:white;border-color:#D97706">
                                <i class="bi bi-chat me-1"></i>Book This Cook
                            </a>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
            <?php else: ?>
            <div class="text-center py-5">
                <div style="font-size:4rem">👨‍🍳</div>
                <h5 class="fw-700 mt-3 mb-2">No cooks found</h5>
                <p class="text-muted">Try a different city or <a href="cook.php">clear filters</a>.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
