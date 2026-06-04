<?php
// =============================================
// header.php — Global Navigation Header
// =============================================
if (session_status() === PHP_SESSION_NONE) session_start();

$current_page = basename($_SERVER['PHP_SELF']);
$base = ''; // adjust if in subdirectory

// Determine base path dynamically
$scriptPath   = str_replace('\\', '/', $_SERVER['SCRIPT_FILENAME']);
$documentRoot = str_replace('\\', '/', rtrim($_SERVER['DOCUMENT_ROOT'], '/'));
if (strncmp($scriptPath, $documentRoot, strlen($documentRoot)) === 0) {
    $relativePath = ltrim(substr($scriptPath, strlen($documentRoot)), '/');
} else {
    $relativePath = basename($scriptPath);
}
$depth = substr_count($relativePath, '/');
$base  = str_repeat('../', max(0, $depth));

// Simple helper: is user logged in?
$is_logged_in = isset($_SESSION['user_id']);
$user_name    = $_SESSION['user_name']  ?? '';
$user_role    = $_SESSION['user_role']  ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title><?= $page_title ?? 'Livora – Roommate, Maid & Cook Finder' ?></title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- AOS Animations -->
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="<?= $base ?>assets/css/style.css" rel="stylesheet">

    <?= $extra_head ?? '' ?>
</head>
<body>

<!-- ===== NAVBAR ===== -->
<nav class="navbar navbar-expand-lg navbar-light livora-navbar sticky-top">
    <div class="container">
        <!-- Brand -->
        <a class="navbar-brand d-flex align-items-center gap-2" href="<?= $base ?>index.php">
            <div class="brand-icon">
                <i class="bi bi-house-heart-fill"></i>
            </div>
            <span class="brand-name">Livora</span>
        </a>

        <!-- Mobile toggle -->
        <button class="navbar-toggler border-0 shadow-none" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav mx-auto gap-1">
                <li class="nav-item">
                    <a class="nav-link <?= ($current_page=='index.php') ? 'active' : '' ?>"
                       href="<?= $base ?>index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($current_page=='roommate.php') ? 'active' : '' ?>"
                       href="<?= $base ?>pages/roommate.php">
                        <i class="bi bi-people me-1"></i>Roommates
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($current_page=='maid.php') ? 'active' : '' ?>"
                       href="<?= $base ?>pages/maid.php">
                        <i class="bi bi-stars me-1"></i>Maids
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($current_page=='cook.php') ? 'active' : '' ?>"
                       href="<?= $base ?>pages/cook.php">
                        <i class="bi bi-cup-hot me-1"></i>Cooks
                    </a>
                </li>
            </ul>

            <div class="navbar-actions d-flex align-items-center gap-2">
                <?php if ($is_logged_in): ?>
                    <a href="<?= $base ?>pages/dashboard.php"
                       class="btn btn-sm btn-outline-primary rounded-pill px-3">
                        <i class="bi bi-speedometer2 me-1"></i>Dashboard
                    </a>
                    <div class="dropdown">
                        <button class="btn btn-primary btn-sm rounded-pill px-3 dropdown-toggle"
                                data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle me-1"></i>
                            <?= htmlspecialchars(explode(' ', $user_name)[0]) ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">
                            <li><h6 class="dropdown-header">
                                <span class="badge-role badge-<?= $user_role ?>"><?= ucfirst($user_role) ?></span>
                                <?= htmlspecialchars($user_name) ?>
                            </h6></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="<?= $base ?>pages/profile.php">
                                <i class="bi bi-person me-2"></i>My Profile</a></li>
                            <li><a class="dropdown-item" href="<?= $base ?>pages/dashboard.php">
                                <i class="bi bi-grid me-2"></i>Dashboard</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="<?= $base ?>backend/logout.php">
                                <i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="<?= $base ?>login.php"
                       class="btn btn-sm btn-outline-primary rounded-pill px-3">Login</a>
                    <a href="<?= $base ?>register.php"
                       class="btn btn-sm btn-primary rounded-pill px-3">
                        Get Started <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
<!-- ===== END NAVBAR ===== -->
