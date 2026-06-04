<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Livora - Trusted Roommates</title>
    <link rel="stylesheet" href="../style/style.css">
</head>
<body>
<?php 
session_start();
include "../database/config.php";
$user_id = (int)$_SESSION["user_id"];
if ($user_id == 0) {
    header("Location: ../auth/login.php?return=" . urlencode($_SERVER["PHP_SELF"]));
    exit();
}
// SAVE ENQUIRY
if (isset($_GET['city']) && strlen($_GET['city']) > 0) {
    $city = mysqli_real_escape_string($conn, $_GET['city']);
    $budget = mysqli_real_escape_string($conn, $_GET['budget'] ?? '');
    $gender = mysqli_real_escape_string($conn, $_GET['gender'] ?? '');
    $duration = mysqli_real_escape_string($conn, $_GET['duration'] ?? '');
    mysqli_query($conn, "INSERT INTO customer_requests (user_id, city, min_price, time_type, skills) VALUES ($user_id, '$city', '$budget', '$duration', '$gender')");
}
?>
<?php include("../frontend/navbar.php"); ?>

<a href="../profile/my_enquiries.php" style="position: fixed; top: 100px; right: 20px; z-index: 999; background: linear-gradient(135deg, #ff6b6b, #ff5252); color: white; padding: 12px 24px; border-radius: 30px; font-weight: 600; box-shadow: 0 8px 25px rgba(255,107,107,0.4); text-decoration: none;">📋 My Enquiries</a>

<!-- Hero -->
<section class="service-hero" style="background: linear-gradient(135deg, #ff6b6b, #ff5252, #ff1744);">
    <div class="hero-content">
        <h1>Find Perfect <span class="highlight" style="color: #fff3e0;">Roommates</span></h1>
        <p>Share rent, share life. Verified profiles only.</p>
        <div class="hero-buttons">
            <a href="../user/add_service.php?type=roommate" class="btn btn-primary">List Your Room</a>
        </div>
    </div>
</section>

<!-- Form -->
<section class="container" style="max-width: 1000px; padding-top: 200px;">
    <div style="background: white; padding: 40px; border-radius: 25px; box-shadow: 0 25px 70px rgba(0,0,0,0.15);">
        <h2 style="text-align: center; margin-bottom: 30px; color: #1f2937; font-size: 32px;">Find Your Roommate</h2>
        <form method="GET">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 25px;">
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #374151;">City</label>
                    <input type="text" name="city" value="<?php echo htmlspecialchars($_GET['city'] ?? ''); ?>" placeholder="Mumbai" required style="width: 100%; padding: 15px; border: 2px solid #d1d5db; border-radius: 12px;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #374151;">Rent Budget ₹</label>
                    <input type="text" name="budget" value="<?php echo htmlspecialchars($_GET['budget'] ?? ''); ?>" placeholder="10000" style="width: 100%; padding: 15px; border: 2px solid #d1d5db; border-radius: 12px;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #374151;">Gender</label>
                    <select name="gender" style="width: 100%; padding: 15px; border: 2px solid #d1d5db; border-radius: 12px;">
                        <option value="">Any</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                    </select>
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #374151;">Duration</label>
                    <select name="duration" style="width: 100%; padding: 15px; border: 2px solid #d1d5db; border-radius: 12px;">
                        <option value="">Any</option>
                        <option value="short">Short Term</option>
                        <option value="long">Long Term</option>
                    </select>
                </div>
            </div>
            <button type="submit" style="width: 100%; padding: 20px; background: linear-gradient(135deg, #ff6b6b, #ff5252); color: white; border: none; border-radius: 15px; font-size: 20px; font-weight: 700; cursor: pointer; margin-top: 25px; box-shadow: 0 10px 30px rgba(255,107,107,0.4);">🔍 Find Roommates (Save Enquiry)</button>
        </form>
    </div>
</section>

<!-- Roommates Grid -->
<section class="container">
    <?php
    $where = ["type='roommate'"];
    if (!empty($_GET['city'])) $where[] = "city LIKE '%" . mysqli_real_escape_string($conn, $_GET['city']) . "%'";
    $sql = "SELECT * FROM services WHERE " . implode(' AND ', $where) . " ORDER BY created_at DESC LIMIT 12";
    $result = mysqli_query($conn, $sql);
    ?>
    <div class="services-grid">
        <?php if(mysqli_num_rows($result) > 0): ?>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
            <div class="service-card">
                <div class="service-image">
                    <img src="../Images/roommate.jpg" alt="Roommate">
                    <span class="badge top">Verified</span>
                </div>
                <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                <p><?php echo htmlspecialchars($row['city']); ?> • <?php echo htmlspecialchars($row['price']); ?>/month</p>
                <div class="rating">★★★★★ <?php echo number_format($row['rating'] ?? 4.6,1); ?></div>
                <a href="../user/chat.php?id=<?php echo $row['id']; ?>" class="btn" style="background: linear-gradient(135deg, #ff6b6b, #ff5252);">Chat Now</a>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div style="text-align: center; padding: 80px; background: linear-gradient(135deg, #ffebee, #ffcdd2); border-radius: 20px;">
                <img src="../Images/roommate.jpg" alt="No Roommates" style="width: 200px; height: 200px; object-fit: cover; border-radius: 20px; margin-bottom: 20px;">
                <h2 style="color: #c62828;">No roommates match yet</h2>
                <p style="color: #b71c1c; font-size: 18px;">Your enquiry saved - roommates will contact you!</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<footer class="footer">
    <div class="footer-bottom">
        <p>© 2024 Livora</p>
    </div>
</footer>
</body>
</html>
