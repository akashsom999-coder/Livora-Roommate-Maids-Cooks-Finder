<?php
// =============================================
// index.php — Livora Homepage
// =============================================
$page_title = 'Livora – Find Roommates, Maids & Cooks';
require_once 'includes/db.php';
require_once 'includes/header.php';

// Fetch latest listings for display
$roommates = mysqli_query($conn,
    "SELECT r.*, u.name AS owner FROM roommates r
     JOIN users u ON r.user_id = u.id
     WHERE r.available = 1 ORDER BY r.created_at DESC LIMIT 3");

$services = mysqli_query($conn,
    "SELECT * FROM services ORDER BY created_at DESC LIMIT 6");
?>

<!-- ===== HERO ===== -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <!-- Left Text -->
            <div class="col-lg-6">
                <div class="hero-eyebrow fade-up">
                    <span class="live-dot"></span>
                    Trusted by 10,000+ Indians
                </div>
                <h1 class="hero-title fade-up delay-1">
                    Find Your Perfect<br>
                    <span class="highlight">Home Squad</span>
                </h1>
                <p class="hero-subtitle fade-up delay-2">
                    Discover verified roommates, trusted maids, and expert cooks —
                    all in your city, at your budget, on your terms.
                </p>
                <div class="d-flex flex-wrap gap-3 fade-up delay-3">
                    <a href="pages/roommate.php" class="btn btn-primary btn-lg rounded-pill px-4">
                        <i class="bi bi-people me-2"></i>Find Roommate
                    </a>
                    <a href="pages/maid.php" class="btn btn-outline-primary btn-lg rounded-pill px-4">
                        <i class="bi bi-stars me-2"></i>Hire Help
                    </a>
                </div>
                <!-- Stats -->
                <div class="hero-stats fade-up delay-4">
                    <div>
                        <div class="hero-stat-num" data-count="12000" data-suffix="+">0</div>
                        <div class="hero-stat-label">Verified Listings</div>
                    </div>
                    <div>
                        <div class="hero-stat-num" data-count="50" data-suffix="+">0</div>
                        <div class="hero-stat-label">Cities Covered</div>
                    </div>
                    <div>
                        <div class="hero-stat-num" data-count="98" data-suffix="%">0</div>
                        <div class="hero-stat-label">Happy Users</div>
                    </div>
                </div>
            </div>

            <!-- Right Visual -->
            <div class="col-lg-6">
                <div class="hero-visual" data-aos="fade-left">
                    <div class="hero-cards-grid">
                        <!-- Roommate card -->
                        <div class="hero-mini-card">
                            <div class="hmc-icon icon-blue">🏠</div>
                            <div class="hmc-title">2BHK, Andheri</div>
                            <div class="hmc-meta">₹12,000 / mo · Shared</div>
                            <div class="mt-2">
                                <span class="tag tag-blue">Available</span>
                            </div>
                        </div>
                        <!-- Cook card -->
                        <div class="hero-mini-card">
                            <div class="hmc-icon icon-yellow">👨‍🍳</div>
                            <div class="hmc-title">Ravi K. — Cook</div>
                            <div class="hmc-meta">Bangalore · ₹12,000/mo</div>
                            <div class="rating-stars mt-1">★★★★★</div>
                        </div>
                        <!-- Maid card (full width) -->
                        <div class="hero-mini-card span2">
                            <div class="d-flex align-items-center gap-3">
                                <div class="hmc-icon icon-purple mb-0">🧹</div>
                                <div>
                                    <div class="hmc-title">Priya Sharma — Maid</div>
                                    <div class="hmc-meta">South Delhi · 5 yrs exp · ₹8,000/mo</div>
                                    <div class="d-flex gap-2 mt-2">
                                        <span class="tag tag-purple">Cleaning</span>
                                        <span class="tag tag-purple">Utensils</span>
                                        <span class="tag tag-purple">Laundry</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Trust badge -->
                        <div class="hero-mini-card span2 text-center py-3">
                            <div class="d-flex justify-content-center align-items-center gap-3">
                                <div class="text-success fw-600">
                                    <i class="bi bi-shield-check-fill fs-4"></i>
                                </div>
                                <div class="text-start">
                                    <div class="fw-600 small">Background Verified</div>
                                    <div class="text-muted" style="font-size:.78rem">All service providers are verified</div>
                                </div>
                                <div class="ms-auto">
                                    <span class="tag tag-green">✓ Trusted</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== SEARCH ===== -->
<section class="search-section py-4">
    <div class="container">
        <div class="search-box" data-aos="fade-up">
            <form action="pages/roommate.php" method="GET" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small fw-600 text-muted">What are you looking for?</label>
                    <select name="type" class="form-select" onchange="updateSearchAction(this)">
                        <option value="">All Services</option>
                        <option value="roommate">🏠 Roommate</option>
                        <option value="maid">🧹 Maid</option>
                        <option value="cook">👨‍🍳 Cook</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-600 text-muted">City</label>
                    <div class="input-group">
                        <span class="input-group-text border-end-0 bg-white">
                            <i class="bi bi-geo-alt text-primary"></i>
                        </span>
                        <input type="text" name="city" class="form-control border-start-0"
                               placeholder="Mumbai, Delhi, Bangalore…">
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-600 text-muted">Max Budget (₹/month)</label>
                    <input type="number" name="budget" class="form-control" placeholder="e.g. 15000">
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100 rounded-pill">
                        <i class="bi bi-search me-2"></i>Search Now
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- ===== SERVICES ===== -->
<section class="py-5 mt-3">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <div class="section-eyebrow mx-auto mb-2">
                <i class="bi bi-grid me-1"></i> What We Offer
            </div>
            <h2 class="section-title">Everything for Your Home Life</h2>
            <p class="section-subtitle mx-auto">
                One platform, three powerful solutions — built for modern urban living.
            </p>
        </div>

        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="0">
                <a href="pages/roommate.php" class="text-decoration-none">
                    <div class="feature-card h-100">
                        <div class="feature-icon icon-blue mx-auto">🏠</div>
                        <h5 class="fw-700 mb-2">Find a Roommate</h5>
                        <p class="text-muted small mb-3">
                            Browse verified room listings across top Indian cities.
                            Filter by budget, city, room type, and gender preference.
                        </p>
                        <div class="d-flex flex-wrap gap-2 justify-content-center">
                            <span class="tag tag-blue">₹4K–₹20K</span>
                            <span class="tag tag-blue">50+ Cities</span>
                            <span class="tag tag-blue">Verified</span>
                        </div>
                        <div class="mt-3 text-primary fw-600 small">
                            Browse Rooms <i class="bi bi-arrow-right ms-1"></i>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <a href="pages/maid.php" class="text-decoration-none">
                    <div class="feature-card h-100">
                        <div class="feature-icon icon-purple mx-auto">🧹</div>
                        <h5 class="fw-700 mb-2">Hire a Maid</h5>
                        <p class="text-muted small mb-3">
                            Find trusted, background-verified maids for daily cleaning,
                            cooking assistance, and household chores.
                        </p>
                        <div class="d-flex flex-wrap gap-2 justify-content-center">
                            <span class="tag tag-purple">Daily Help</span>
                            <span class="tag tag-purple">Part-Time</span>
                            <span class="tag tag-purple">Full-Time</span>
                        </div>
                        <div class="mt-3" style="color:#7C3AED" class="fw-600 small">
                            <strong>Find Maids <i class="bi bi-arrow-right ms-1"></i></strong>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <a href="pages/cook.php" class="text-decoration-none">
                    <div class="feature-card h-100">
                        <div class="feature-icon icon-yellow mx-auto">👨‍🍳</div>
                        <h5 class="fw-700 mb-2">Find a Cook</h5>
                        <p class="text-muted small mb-3">
                            Discover skilled home cooks for daily meals. North Indian,
                            South Indian, Continental — you name it, we have it.
                        </p>
                        <div class="d-flex flex-wrap gap-2 justify-content-center">
                            <span class="tag tag-yellow">Home-style</span>
                            <span class="tag tag-yellow">Multi-cuisine</span>
                            <span class="tag tag-yellow">Tiffin</span>
                        </div>
                        <div class="mt-3 text-warning fw-600 small">
                            <strong>Find Cooks <i class="bi bi-arrow-right ms-1"></i></strong>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- ===== STATS ===== -->
<section class="stats-section">
    <div class="container">
        <div class="row g-4">
            <div class="col-6 col-md-3" data-aos="fade-up">
                <div class="stat-card">
                    <div class="stat-number" data-count="12000" data-suffix="+">0+</div>
                    <div class="stat-label">Listings Posted</div>
                </div>
            </div>
            <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="100">
                <div class="stat-card">
                    <div class="stat-number" data-count="8500" data-suffix="+">0+</div>
                    <div class="stat-label">Happy Families</div>
                </div>
            </div>
            <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="200">
                <div class="stat-card">
                    <div class="stat-number" data-count="50" data-suffix="+">0+</div>
                    <div class="stat-label">Cities</div>
                </div>
            </div>
            <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="300">
                <div class="stat-card">
                    <div class="stat-number" data-count="4" data-suffix=".8★">0★</div>
                    <div class="stat-label">Average Rating</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== LATEST ROOMMATES ===== -->
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4" data-aos="fade-up">
            <div>
                <div class="section-eyebrow mb-2">
                    <i class="bi bi-house me-1"></i> Rooms
                </div>
                <h2 class="section-title mb-0">Latest Roommate Listings</h2>
            </div>
            <a href="pages/roommate.php" class="btn btn-outline-primary rounded-pill d-none d-md-inline-flex">
                View All <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            <?php if (mysqli_num_rows($roommates) > 0):
                while ($r = mysqli_fetch_assoc($roommates)): ?>
            <div class="col-md-4" data-aos="fade-up">
                <div class="listing-card">
                    <div class="card-img-wrap">
                        <div class="card-img-placeholder">🏠<br><small class="fs-6 mt-1"><?= htmlspecialchars($r['room_type']) ?></small></div>
                        <span class="card-badge badge-roommate">Roommate</span>
                    </div>
                    <div class="card-body-custom">
                        <div class="card-title-custom"><?= htmlspecialchars($r['title']) ?></div>
                        <div class="card-meta"><i class="bi bi-geo-alt"></i><?= htmlspecialchars($r['city']) ?><?= $r['area'] ? ', '.$r['area'] : '' ?></div>
                        <div class="card-meta"><i class="bi bi-person"></i>Owner: <?= htmlspecialchars($r['owner']) ?></div>
                        <?php if ($r['gender_pref'] !== 'any'): ?>
                        <div class="card-meta"><i class="bi bi-people"></i><?= ucfirst($r['gender_pref']) ?> preferred</div>
                        <?php endif; ?>
                        <div class="card-price">₹<?= number_format($r['rent']) ?> <small>/ month</small></div>
                        <a href="pages/contact.php?type=roommate&id=<?= $r['id'] ?>"
                           class="btn btn-primary btn-sm w-100 rounded-pill mt-3">
                            <i class="bi bi-chat me-1"></i>Contact Owner
                        </a>
                    </div>
                </div>
            </div>
            <?php endwhile; else: ?>
            <div class="col-12 text-center py-5 text-muted">
                <i class="bi bi-house-x fs-1 d-block mb-3"></i>
                No listings yet. <a href="register.php">Be the first to post!</a>
            </div>
            <?php endif; ?>
        </div>

        <div class="text-center mt-4 d-md-none">
            <a href="pages/roommate.php" class="btn btn-outline-primary rounded-pill">
                View All Roommates <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
</section>

<!-- ===== LATEST SERVICES ===== -->
<section class="py-5" style="background: var(--bg-warm);">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4" data-aos="fade-up">
            <div>
                <div class="section-eyebrow mb-2"><i class="bi bi-stars me-1"></i> Services</div>
                <h2 class="section-title mb-0">Maids & Cooks Near You</h2>
            </div>
            <div class="d-none d-md-flex gap-2">
                <a href="pages/maid.php" class="btn btn-outline-primary rounded-pill btn-sm">Maids</a>
                <a href="pages/cook.php" class="btn btn-outline-primary rounded-pill btn-sm">Cooks</a>
            </div>
        </div>

        <div class="row g-4">
            <?php if (mysqli_num_rows($services) > 0):
                while ($s = mysqli_fetch_assoc($services)):
                    $is_cook = $s['type'] === 'cook';
            ?>
            <div class="col-md-4" data-aos="fade-up">
                <div class="listing-card">
                    <div class="card-img-wrap">
                        <div class="card-img-placeholder">
                            <?= $is_cook ? '👨‍🍳' : '🧹' ?>
                        </div>
                        <span class="card-badge badge-<?= $s['type'] ?>">
                            <?= ucfirst($s['type']) ?>
                        </span>
                    </div>
                    <div class="card-body-custom">
                        <div class="card-title-custom"><?= htmlspecialchars($s['name']) ?></div>
                        <div class="card-meta"><i class="bi bi-geo-alt"></i><?= htmlspecialchars($s['city']) ?><?= $s['area'] ? ', '.$s['area'] : '' ?></div>
                        <div class="card-meta"><i class="bi bi-briefcase"></i><?= $s['experience'] ?> yrs experience</div>
                        <?php if ($s['skills']): ?>
                        <div class="d-flex flex-wrap gap-1 mt-2">
                            <?php foreach (array_slice(explode(',', $s['skills']), 0, 3) as $skill): ?>
                            <span class="tag <?= $is_cook ? 'tag-yellow' : 'tag-purple' ?>"><?= trim($skill) ?></span>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                        <?php if ($s['rating'] > 0): ?>
                        <div class="rating-stars mt-2">
                            <?= str_repeat('★', round($s['rating'])) . str_repeat('☆', 5 - round($s['rating'])) ?>
                            <span class="text-muted small ms-1">(<?= $s['rating'] ?>)</span>
                        </div>
                        <?php endif; ?>
                        <div class="card-price">₹<?= number_format($s['price']) ?> <small>/ <?= str_replace('_',' ',$s['price_type']) ?></small></div>
                        <a href="pages/contact.php?type=<?= $s['type'] ?>&id=<?= $s['id'] ?>"
                           class="btn btn-primary btn-sm w-100 rounded-pill mt-3">
                            <i class="bi bi-chat me-1"></i>Book Now
                        </a>
                    </div>
                </div>
            </div>
            <?php endwhile; else: ?>
            <div class="col-12 text-center py-5 text-muted">
                <i class="bi bi-person-x fs-1 d-block mb-3"></i>
                No services listed yet.
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- ===== HOW IT WORKS ===== -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <div class="section-eyebrow mx-auto mb-2"><i class="bi bi-lightning me-1"></i> Process</div>
            <h2 class="section-title">How Livora Works</h2>
            <p class="section-subtitle mx-auto">Get started in 3 simple steps.</p>
        </div>
        <div class="row g-4 position-relative">
            <?php
            $steps = [
                ['🔍','Search','Browse listings by city, budget, and type. Use smart filters to narrow down.'],
                ['🤝','Connect','Contact service providers or roommates directly. Send a booking request.'],
                ['🏠','Move In','Confirm your match, finalise the deal, and enjoy your new setup!'],
            ];
            foreach ($steps as $i => [$icon, $title, $desc]):
            ?>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">
                <div class="how-step position-relative">
                    <?php if ($i < 2): ?><div class="step-connector d-none d-md-block"></div><?php endif; ?>
                    <div class="step-number"><?= $i + 1 ?></div>
                    <div class="fs-2 mb-2"><?= $icon ?></div>
                    <h5 class="fw-700"><?= $title ?></h5>
                    <p class="text-muted small"><?= $desc ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ===== TESTIMONIALS ===== -->
<section class="py-5" style="background: var(--bg-warm);">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <div class="section-eyebrow mx-auto mb-2"><i class="bi bi-chat-quote me-1"></i> Reviews</div>
            <h2 class="section-title">What Our Users Say</h2>
        </div>
        <div class="row g-4">
            <?php
            $testimonials = [
                ['Karan Mehta', 'Mumbai', 'Found an amazing roommate within 2 days. The filters made it super easy. Highly recommend Livora!', '★★★★★'],
                ['Pooja Iyer', 'Bangalore', 'Hired a cook through Livora — Ravi is excellent! Very hygienic, great North Indian food daily.', '★★★★★'],
                ['Arjun Singh', 'Delhi', 'The maid I found through Livora has been working with us for 6 months. Reliable and trustworthy!', '★★★★☆'],
            ];
            foreach ($testimonials as $i => [$name, $city, $text, $stars]):
            ?>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">
                <div class="testimonial-card h-100">
                    <div class="quote-icon">"</div>
                    <p class="small text-muted mb-3 lh-lg"><?= $text ?></p>
                    <div class="d-flex align-items-center gap-3 mt-auto">
                        <div class="testimonial-avatar">
                            <?= strtoupper($name[0]) ?>
                        </div>
                        <div>
                            <div class="fw-600 small"><?= $name ?></div>
                            <div class="text-muted" style="font-size:.75rem"><?= $city ?></div>
                            <div class="rating-stars" style="font-size:.75rem"><?= $stars ?></div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ===== CTA BANNER ===== -->
<section class="py-5">
    <div class="container">
        <div class="rounded-xl p-5 text-center"
             style="background: linear-gradient(135deg, var(--primary) 0%, #c94a18 100%);"
             data-aos="fade-up">
            <h2 class="text-white fw-700 mb-2" style="font-family: var(--font-display)">
                Ready to Find Your Home Squad?
            </h2>
            <p class="text-white mb-4" style="opacity:.85">
                Join thousands of Indians who've already found their perfect roommate, maid, or cook.
            </p>
            <div class="d-flex justify-content-center gap-3 flex-wrap">
                <a href="register.php" class="btn btn-light btn-lg rounded-pill px-4 fw-600">
                    <i class="bi bi-person-plus me-2"></i>Sign Up Free
                </a>
                <a href="pages/roommate.php" class="btn btn-outline-light btn-lg rounded-pill px-4">
                    Browse Listings
                </a>
            </div>
        </div>
    </div>
</section>

<script>
function updateSearchAction(sel) {
    const form = sel.closest('form');
    const map = {
        'roommate': 'pages/roommate.php',
        'maid':     'pages/maid.php',
        'cook':     'pages/cook.php',
        '':         'pages/roommate.php'
    };
    form.action = map[sel.value] || map[''];
}
</script>

<?php require_once 'includes/footer.php'; ?>
