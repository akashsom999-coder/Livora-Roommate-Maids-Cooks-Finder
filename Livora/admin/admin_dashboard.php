<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<link rel="stylesheet" href="../style/style.css">
</head>

<body>

<?php 
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}
include("../database/config.php");

// Fetch stats
$total_users = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM users"))[0];
$total_services = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM services"))[0];
$total_requests = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM customer_requests"))[0];
?>

<?php include("admin_navbar.php"); ?>

<div class="container">

<h2>Admin Dashboard</h2>

<div class="dashboard-grid">

<div class="stat">
Total Users<br><?php echo $total_users; ?>
</div>

<div class="stat">
Total Listings<br><?php echo $total_services; ?>
</div>

<div class="stat">
Total Requests<br><?php echo $total_requests; ?>
</div>

</div>

<br>

<div class="grid">

<div class="card">

<h3>Add New Service</h3>

<p>Add roommate, maid, or cook manually.</p>

<a href="admin_add_service.php" class="btn">Add Service</a>

</div>

<div class="card">

<h3>Manage Listings</h3>

<p>View and delete services.</p>

<a href="admin_manage_services.php" class="btn">Manage</a>

</div>

</div>

</div>

</body>
</html>