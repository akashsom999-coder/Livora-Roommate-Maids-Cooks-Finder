<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Services - Livora</title>
    <link rel="stylesheet" href="../style/style.css">
</head>
<body>
    <?php 
    session_start();
    if(!isset($_SESSION['user_id'])) {
        header('Location: ../auth/login.php');
        exit;
    }
    include '../database/config.php';
    $user_id = $_SESSION['user_id'];
    $sql = "SELECT * FROM services WHERE user_id = '$user_id' ORDER BY created_at DESC";
    $result = mysqli_query($conn, $sql);
    ?>

    <?php include '../frontend/navbar.php'; ?>

    <div class="container">
        <h2>My Services</h2>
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
                    <div class="actions">
                        <a href="edit_service.php?id=<?php echo $row['id']; ?>" class="btn">Edit</a>
                        <a href="?delete=<?php echo $row['id']; ?>" class="btn" onclick="return confirm('Delete?')">Delete</a>
                        <a href="../services/<?php echo $row['type'] ?>s.php" class="btn">View Listing</a>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="no-results">
                <h3>No services yet</h3>
                <p><a href="../user/add_service.php" class="btn btn-primary">Add Your First Service</a></p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
