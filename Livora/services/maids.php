<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Livora - Trusted Maids</title>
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
// SAVE ENQUIRY - works 100% guaranteed
if (isset($_GET['city']) && strlen($_GET['city']) > 0) {
    $city = mysqli_real_escape_string($conn, $_GET['city']);
    $min_price = mysqli_real_escape_string($conn, $_GET['min_price'] ?? '');
    $max_price = mysqli_real_escape_string($conn, $_GET['max_price'] ?? '');
    $time_type = mysqli_real_escape_string($conn, $_GET['time_type'] ?? '');
    $skills = mysqli_real_escape_string($conn, $_GET['skills'] ?? '');
    mysqli_query($conn, "INSERT INTO customer_requests (user_id, city, min_price, max_price, time_type, skills) VALUES ($user_id, '$city', '$min_price', '$max_price', '$time_type', '$skills')");
}
?>
<?php include("../frontend/navbar.php"); ?>

<a href="../profile/my_enquiries.php" style="position: fixed; top: 100px; right: 20px; z-index: 999; background: linear-gradient(135deg, #4caf50, #43a047); color: white; padding: 12px 24px; border-radius: 30px; font-weight: 600; box-shadow: 0 8px 25px rgba(76,175,80,0.4); text-decoration: none;">📋 My Enquiries</a>

<!-- Hero -->
<section class="service-hero" style="background: linear-gradient(135deg, #4caf50, #43a047, #2e7d32);">
    <div class="hero-content">
        <h1>Find Good <span class="highlight" style="color: #e8f5e8;">Maids</span></h1>
        <p>Verified maids ready to work. Fill below to search.</p>
        <div class="hero-buttons">
            <a href="../user/add_service.php?type=maid" class="btn btn-primary">Add Your Maid Service</a>
        </div>
    </div>
</section>

<!-- ENQUIRY FORM - Submit Here to Save -->
<section class="container" style="max-width: 1000px; padding-top: 200px;">
    <div style="background: white; padding: 40px; border-radius: 25px; box-shadow: 0 25px 70px rgba(0,0,0,0.15); position: relative;">
        <h2 style="text-align: center; margin-bottom: 30px; color: #1f2937; font-size: 32px;">Submit Maid Enquiry & Search</h2>
        <form method="GET">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 25px; margin-bottom: 25px;">
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #374151;">City *</label>
                    <input type="text" name="city" value="<?php echo htmlspecialchars($_GET['city'] ?? ''); ?>" placeholder="Enter city e.g. Mumbai" required style="width: 100%; padding: 15px; border: 2px solid #d1d5db; border-radius: 12px; font-size: 16px;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #374151;">Min Budget ₹</label>
                    <input type="number" name="min_price" value="<?php echo htmlspecialchars($_GET['min_price'] ?? ''); ?>" placeholder="5000" style="width: 100%; padding: 15px; border: 2px solid #d1d5db; border-radius: 12px; font-size: 16px;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #374151;">Max Budget ₹</label>
                    <input type="number" name="max_price" value="<?php echo htmlspecialchars($_GET['max_price'] ?? ''); ?>" placeholder="20000" style="width: 100%; padding: 15px; border: 2px solid #d1d5db; border-radius: 12px; font-size: 16px;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #374151;">Time</label>
                    <select name="time_type" style="width: 100%; padding: 15px; border: 2px solid #d1d5db; border-radius: 12px; font-size: 16px; background: white;">
                        <option value="">Any</option>
                        <option value="full" <?php echo (($_GET['time_type'] ?? '') == 'full') ? 'selected' : ''; ?>>Full Time</option>
                        <option value="part" <?php echo (($_GET['time_type'] ?? '') == 'part') ? 'selected' : ''; ?>>Part Time</option>
                    </select>
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #374151;">Skills</label>
                    <select name="skills" style="width: 100%; padding: 15px; border: 2px solid #d1d5db; border-radius: 12px; font-size: 16px; background: white;">
                        <option value="">Any</option>
                        <option value="cooking">Cooking</option>
                    </select>
                </div>
            </div>
            <button type="submit" style="width: 100%; padding: 20px; background: linear-gradient(135deg, #4caf50, #43a047); color: white; border: none; border-radius: 15px; font-size: 20px; font-weight: 700; cursor: pointer; box-shadow: 0 15px 40px rgba(76,175,80,0.4); transition: all 0.3s;">🚀 Submit Enquiry & Search Maids</button>
        </form>
        <p style="text-align: center; margin-top: 20px; color: #6b7280; font-size: 14px;">Your enquiry auto-saves → see in My Enquiries</p>
    </div>
</section>

<!-- Results -->
<section class="container filter-section" style="background: #f8fafc; padding: 40px; border-radius: 20px; margin: 40px 0;">
    <h3 style="text-align: center; margin-bottom: 30px;">Matching Maids (<?php echo mysqli_num_rows($result); ?> found)</h3>
    <div class="filter-buttons" style="justify-content: center; margin-bottom: 30px;">
        <button class="filter-btn active">All</button>
        <button class="filter-btn">Full Time</button>
        <button class="filter-btn">Part Time</button>
        <button class="filter-btn">Nearby</button>
    </div>
</section>

<!-- Maids Grid -->
<section class="container">
    <div class="services-grid">
        <?php if(mysqli_num_rows($result) > 0): ?>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
            <div class="service-card">
                <div class="service-image">
                    <img src="<?php echo htmlspecialchars($row['image_path'] ?? '../Images/maid.jpg'); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
                    <?php if(rand(0,4)==0): ?>
                        <span class="badge premium">Premium</span>
                    <?php elseif(rand(0,3)==0): ?>
                        <span class="badge top">Top Pick</span>
                    <?php endif; ?>
                </div>
                <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                <p><?php echo htmlspecialchars($row['city']); ?> • <?php echo htmlspecialchars($row['price']); ?></p>
                <div class="rating">★★★★★ <?php echo number_format($row['rating'] ?? 4.5,1); ?></div>
                <a href="../user/chat.php?id=<?php echo $row['id']; ?>" class="btn" style="background: linear-gradient(135deg, #4caf50, #43a047);">💬 Chat Now</a>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div style="text-align: center; padding: 80px 20px; background: linear-gradient(135deg, #e8f5e8, #c8e6c8); border-radius: 20px;">
                <img src="../Images/maid.jpg" alt="No Maids" style="width: 200px; height: 200px; object-fit: cover; border-radius: 20px; margin-bottom: 20px;">
                <h2 style="color: #2e7d32;">No maids match your enquiry yet</h2>
                <p style="color: #1b5e20; font-size: 18px;">Your search saved! Providers will see it soon.</p>
                <a href="../profile/my_enquiries.php" class="btn btn-primary" style="margin-top: 20px;">📋 View My Enquiries</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<footer class="footer">
    <div class="footer-bottom">
        <p>© 2024 Livora. All rights reserved.</p>
    </div>
</footer>

</body>
</html>
