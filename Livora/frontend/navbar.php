<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<nav class="navbar">
    <a href="../frontend/index.php" class="logo">Livora</a>
<div class="nav-links">
        <a href="index.php">Home</a>
        <a href="../services/roomates.php">Roommates</a>
        <a href="../services/maids.php">Maids</a>
        <a href="../services/cooks.php">Cooks</a>
        <a href="about.php">About</a>
        <a href="contact.php">Contact</a>
        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="../user/dashboard.php"><?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Dashboard'); ?></a>
            <a href="../profile/my_services.php">My Services</a>
            <a href="../profile/my_enquiries.php">My Enquiries</a>
            <a href="../auth/logout.php" class="btn-nav">Logout</a>
        <?php else: ?>
            <a href="../auth/login.php" class="btn-nav">Login</a>
            <a href="../auth/register.php" class="btn-nav btn-secondary">Register</a>
        <?php endif; ?>

    </div>

</nav>
