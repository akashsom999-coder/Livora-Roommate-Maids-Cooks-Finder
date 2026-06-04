<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Users - Admin | Livora</title>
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

// Handle ban/unban
if (isset($_GET['ban'])) {
    $id = (int)$_GET['ban'];
    mysqli_query($conn, "UPDATE users SET role = 'banned' WHERE id = $id");
    header("Location: admin_manage_users.php");
    exit();
}
if (isset($_GET['unban'])) {
    $id = (int)$_GET['unban'];
    mysqli_query($conn, "UPDATE users SET role = 'user' WHERE id = $id");
    header("Location: admin_manage_users.php");
    exit();
}

// Fetch users
$sql = "SELECT * FROM users ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<?php include("admin_navbar.php"); ?>

<div class="container">
  <h2>Manage Users (<?php echo mysqli_num_rows($result); ?> total)</h2>
  <?php if(mysqli_num_rows($result) > 0): ?>
    <div class="services-grid">
      <?php while($row = mysqli_fetch_assoc($result)): ?>
      <div class="service-card">
        <h3><?php echo htmlspecialchars($row['name']); ?></h3>
        <p><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($row['email']); ?></p>
        <p><i class="fas fa-phone"></i> <?php echo htmlspecialchars($row['phone']); ?></p>
        <p><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($row['city']); ?></p>
        <p><strong>Role:</strong> <?php echo htmlspecialchars($row['role']); ?></p>
        <div class="actions">
          <?php if($row['role'] == 'user'): ?>
            <a href="?ban=<?php echo $row['id']; ?>" class="btn" onclick="return confirm('Ban this user?')" style="background: #f44336;">Ban</a>
          <?php elseif($row['role'] == 'banned'): ?>
            <a href="?unban=<?php echo $row['id']; ?>" class="btn" style="background: #4caf50;">Unban</a>
          <?php endif; ?>
          <a href="mailto:<?php echo $row['email']; ?>" class="btn">Email</a>
        </div>
      </div>
      <?php endwhile; ?>
    </div>
  <?php else: ?>
    <div class="no-results">
      <h3>No users found</h3>
    </div>
  <?php endif; ?>
</div>
</body>
</html>
