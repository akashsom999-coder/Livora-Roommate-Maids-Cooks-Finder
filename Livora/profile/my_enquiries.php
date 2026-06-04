<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Enquiries - Livora</title>
    <link rel="stylesheet" href="../style/style.css">
</head>
<body>
<?php 
session_start();
include "../database/config.php";
$user_id = (int)$_SESSION["user_id"];
if ($user_id == 0) {
    header("Location: ../auth/login.php");
    exit();
}
?>
<?php include("../frontend/navbar.php"); ?>

<section class="container" style="max-width: 1200px;">
    <h1 style="text-align: center; margin-bottom: 40px; font-size: 36px; color: #1f2937;">📋 My Enquiries History</h1>
    
    <?php
    $result = mysqli_query($conn, "SELECT * FROM customer_requests WHERE user_id = $user_id ORDER BY created_at DESC");
    $count = mysqli_num_rows($result);
    ?>
    
    <?php if ($count > 0): ?>
        <div class="services-grid">
            <?php while($row = mysqli_fetch_assoc($result)): ?>
            <div class="service-card" style="padding: 30px; position: relative;">
                <div style="position: absolute; top: 20px; right: 20px; background: #10b981; color: white; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                    <?php echo date('M d', strtotime($row['created_at'])); ?>
                </div>
                <h3 style="margin-bottom: 15px; color: #1f2937;">Enquiry #<?php echo $row['id']; ?></h3>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 25px; font-size: 16px;">
                    <div><strong>City:</strong> <?php echo htmlspecialchars($row['city']); ?></div>
                    <?php if($row['min_price'] || $row['max_price']): ?>
                    <div><strong>Budget:</strong> ₹<?php echo htmlspecialchars($row['min_price'] ?: 'Any'); ?> - ₹<?php echo htmlspecialchars($row['max_price'] ?: 'Any'); ?></div>
                    <?php endif; ?>
                    <?php if($row['time_type']): ?>
                    <div><strong>Time:</strong> <?php echo ucfirst(str_replace('_', ' ', $row['time_type'])); ?></div>
                    <?php endif; ?>
                    <?php if($row['skills']): ?>
                    <div><strong>Skills:</strong> <?php echo htmlspecialchars($row['skills']); ?></div>
                    <?php endif; ?>
                </div>
                <div style="display: flex; gap: 15px;">
                    <a href="../services/maids.php?city=<?php echo urlencode($row['city']); ?>&min_price=<?php echo urlencode($row['min_price']); ?>&max_price=<?php echo urlencode($row['max_price']); ?>&time_type=<?php echo urlencode($row['time_type']); ?>&skills=<?php echo urlencode($row['skills']); ?>" class="btn btn-primary" style="flex: 1;">🔍 Search Again</a>
                    <button onclick="deleteEnquiry(<?php echo $row['id']; ?>)" style="flex: 1; background: #ef4444; color: white; border: none; padding: 15px; border-radius: 12px; font-weight: 600; cursor: pointer;">🗑️ Delete</button>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <div style="text-align: center; margin-top: 40px; color: #6b7280;">
            Total: <?php echo $count; ?> enquiries saved
        </div>
    <?php else: ?>
        <div style="text-align: center; padding: 80px 40px; background: linear-gradient(135deg, #f8fafc, #e2e8f0); border-radius: 25px; box-shadow: 0 20px 60px rgba(0,0,0,0.1);">
            <h2 style="color: #6b7280; margin-bottom: 20px;">No enquiries yet</h2>
            <p style="font-size: 18px; margin-bottom: 30px;">Submit searches on <a href="../services/maids.php" style="color: #14b8a6; font-weight: 600;">Maids</a>, <a href="../services/cooks.php" style="color: #14b8a6; font-weight: 600;">Cooks</a>, or <a href="../services/roomates.php" style="color: #14b8a6; font-weight: 600;">Roommates</a></p>
            <a href="../services/maids.php" class="btn btn-primary" style="padding: 15px 40px; font-size: 18px;">Start Searching</a>
        </div>
    <?php endif; ?>
</section>

<script>
function deleteEnquiry(id) {
    if (confirm('Delete this enquiry?')) {
        fetch('delete_enquiry.php', {
            method: 'POST',
            body: 'id=' + id
        }).then(r => r.text()).then(() => location.reload());
    }
}
</script>

<footer class="footer">
    <div class="footer-bottom">
        <p>© 2024 Livora</p>
    </div>
</footer>
</body>
</html>
