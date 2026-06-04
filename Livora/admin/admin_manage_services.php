<!DOCTYPE html>
<html>
<head>
<title>Manage Services</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="navbar">
<a href="admin_dashboard.php">Dashboard</a>
</div>

<div class="container">
  <h2>All Services (<?php echo mysqli_num_rows($result); ?> total)</h2>
  <?php if(mysqli_num_rows($result) > 0): ?>
    <div class="services-grid">
      <?php while($row = mysqli_fetch_assoc($result)): ?>
      <div class="service-card">
        <div class="service-image">
          <img src="<?php echo htmlspecialchars($row['image_path']); ?>" alt="<?php echo htmlspecialchars($row['type']); ?>">
        </div>
        <h3><?php echo htmlspecialchars($row['name']); ?> - <?php echo ucfirst($row['type']); ?></h3>
        <p><?php echo htmlspecialchars($row['city']); ?> • <?php echo htmlspecialchars($row['price']); ?></p>
        <p><?php echo htmlspecialchars(substr($row['description'],0,100)); ?>...</p>
        <div class="rating">Rating: <?php echo number_format($row['rating'] ?? 0, 1); ?> ★</div>
        <div class="actions">
          <a href="?delete=<?php echo $row['id']; ?>" class="btn" onclick="return confirm('Delete this service?')" style="background: #f44336;">Delete</a>
          <a href="../profile/edit_service.php?id=<?php echo $row['id']; ?>" class="btn">Edit</a>
        </div>
      </div>
      <?php endwhile; ?>
    </div>
  <?php else: ?>
    <div class="no-results">
      <h3>No services found</h3>
      <p><a href="admin_add_service.php" class="btn btn-primary">Add First Service</a></p>
    </div>
  <?php endif; ?>
</div>

</body>
</html>
