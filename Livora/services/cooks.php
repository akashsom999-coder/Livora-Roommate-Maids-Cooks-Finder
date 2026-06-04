<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Livora - Trusted Cooks</title>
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
if (isset($_GET['city']) && strlen($_GET['city']) > 0) {
    $city = mysqli_real_escape_string($conn, $_GET['city']);
    $min_price = mysqli_real_escape_string($conn, $_GET['min_price'] ?? '');
    $max_price = mysqli_real_escape_string($conn, $_GET['max_price'] ?? '');
    $cuisine = mysqli_real_escape_string($conn, $_GET['cuisine'] ?? '');
    mysqli_query($conn, "INSERT INTO customer_requests (user_id, city, min_price, max_price, skills) VALUES ($user_id, '$city', '$min_price', '$max_price', '$cuisine')");
}
?>
<?php include("../frontend/navbar.php"); ?>

<a href="../profile/my_enquiries.php" style="position: fixed; top: 100px; right: 20px; z-index: 999; background: linear-gradient(135deg, #ff9800, #f57c00); color: white; padding: 12px 24px; border-radius: 30px; font-weight: 600; box-shadow: 0 8px 25px rgba(255,152,0,0.4); text-decoration: none;">📋 My Enquiries</a>

<!-- Hero -->
<section class="service-hero" style="background: linear-gradient(135deg, #ff9800, #f57c00, #ef6c00);">
    <div class="hero-content">
        <h1>Find Expert <span class="highlight" style="color: #fff8e1;">Cooks</span></h1>
        <p>Professional home cooks for daily meals.</p>
        <div class="hero-buttons">
            <a href="../user/add_service.php?type=cook" class="btn btn-primary">List Your Cooking</a>
        </div>
    </div>
</section>

<!-- Cook Finder Form -->
<section class="container" style="max-width: 1000px; padding-top: 200px;">
    <div style="background: white; padding: 40px; border-radius: 25px; box-shadow: 0 25px 70px rgba(0,0,0,0.15);">
        <h2 style="text-align: center; margin-bottom: 30px; color: #1f2937; font-size: 32px;">Find Perfect Cook</h2>
        <form method="GET">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 25px;">
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #374151;">City</label>
                    <input type="text" name="city" value="<?php echo htmlspecialchars($_GET['city'] ?? ''); ?>" placeholder="Mumbai" required style="width: 100%; padding: 15px; border: 2px solid #d1d5db; border-radius: 12px;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #374151;">Min Budget ₹/month</label>
                    <input type="text" name="min_price" value="<?php echo htmlspecialchars($_GET['min_price'] ?? ''); ?>" placeholder="8000" style="width: 100%; padding: 15px; border: 2px solid #d1d5db; border-radius: 12px;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #374151;">Max Budget ₹/month</label>
                    <input type="text" name="max_price" value="<?php echo htmlspecialchars($_GET['max_price'] ?? ''); ?>" placeholder="15000" style="width: 100%; padding: 15px; border: 2px solid #d1d5db; border-radius: 12px;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #374151;">Cuisine</label>
                    <select name="cuisine" style="width: 100%; padding: 15px; border: 2px solid #d1d5db; border-radius: 12px;">
                        <option value="">Any</option>
                        <option value="indian">Indian</option>
                        <option value="south indian">South Indian</option>
                        <option value="healthy">Healthy</option>
                    </select>
                </div>
            </div>
            <button type="submit" style="width: 100%; padding: 20px; background: linear-gradient(135deg, #ff9800, #f57c00); color: white; border: none; border-radius: 15px; font-size: 20px; font-weight: 700; cursor: pointer; margin-top: 25px; box-shadow: 0 10px 30px rgba(255,152,0,0.4);">🔍 Find Cooks (Save Enquiry)</button>
        </form>
    </div>
</section>

<!-- Cooks Grid -->
<section class="container">
    <?php
    $where = ["type='cook'"];
    if (!empty($_GET['city'])) $where[] = "city LIKE '%" . mysqli_real_escape_string($conn, $_GET['city']) . "%'";
    $sql = "SELECT * FROM services WHERE " . implode(' AND ', $where) . " ORDER BY created_at DESC LIMIT 12";
    $result = mysqli_query($conn, $sql);
    ?>
    <div class="services-grid">
        <?php if(mysqli_num_rows($result) > 0): ?>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
            <div class="service-card">
                <div class="service-image">
                    <img src="../Images/cook.jpg" alt="Cook">
                    <span class="badge premium">Home Chef</span>
                </div>
                <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                <p><?php echo htmlspecialchars($row['city']); ?> • <?php echo htmlspecialchars($row['price']); ?></p>
                <div class="rating">★★★★★ <?php echo number_format($row['rating'] ?? 4.7,1); ?></div>
                <a href="../user/chat.php?id=<?php echo $row['id']; ?>" class="btn" style="background: linear-gradient(135deg, #ff9800, #f57c00);">Chat Now</a>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div style="text-align: center; padding: 80px; background: linear-gradient(135deg, #fff3e0, #ffcc80); border-radius: 20px;">
                <img src="../Images/cook.jpg" alt="No Cooks" style="width: 200px; height: 200px; object-fit: cover; border-radius: 20px; margin-bottom: 20px;">
                <h2 style="color: #e65100;">No cooks match yet</h2>
                <p style="color: #bf360c; font-size: 18px;">Enquiry saved - cooks will respond!</p>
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
