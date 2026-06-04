<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Requests - Admin | Livora</title>
  <link rel="stylesheet" href="../style/style.css">
</head>
<body>
<?php 
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}
include '../database/config.php';

// Fetch requests
$sql = "SELECT cr.*, u.name as user_name FROM customer_requests cr JOIN users u ON cr.user_id = u.id ORDER BY cr.created_at DESC";
$result = mysqli_query($conn, $sql);
?>

<?php include("admin_navbar.php"); ?>

<div class="container">
  <h2>Customer Requests (<?php echo mysqli_num_rows($result); ?> total)</h2>
  <?php if(mysqli_num_rows($result) > 0): ?>
    <div class="services-grid">
      <?php while($row = mysqli_fetch_assoc($result)): ?>
      <div class="service-card">
        <h3>Request by <?php echo htmlspecialchars($row['user_name']); ?></h3>
        <p><strong>City:</strong> <?php echo htmlspecialchars($row['city']); ?></p>
        <p><strong>Budget:</strong> ₹<?php echo htmlspecialchars($row['min_price'] ?? ''); ?> - ₹<?php echo htmlspecialchars($row['max_price'] ?? ''); ?></p>
        <p><strong>Skills:</strong> <?php echo htmlspecialchars($row['skills']); ?></p>
        <p><strong>Time:</strong> <?php echo htmlspecialchars($row['time_type']); ?></p>
        <p><small>Created: <?php echo $row['created_at']; ?></small></p>
        <div class="actions">
          <a href="mailto:<?php echo $row['user_name']; ?>'s email" class="btn">Contact User</a>
          <a href="?delete=<?php echo $row['id']; ?>" class="btn" onclick="return confirm('Delete request?')" style="background: #f44336;">Delete</a>
        </div>
      </div>
      <?php endwhile; ?>
    </div>
  <?php else: ?>
    <div class="no-results">
      <h3>No requests found</h3>
    </div>
  <?php endif; ?>
</div>
</body>
</html>
