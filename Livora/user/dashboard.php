<!DOCTYPE html>
<html>
<head>
<title>User Dashboard</title>
<link rel="stylesheet" href="../style/style.css">
</head>
<body>

<?php include("../frontend/navbar.php"); ?>

<div class="container">

<h2>User Dashboard</h2>

<div class="dashboard-grid">

<div class="stat">
Total Services<br>5
</div>

<div class="stat">
Messages<br>12
</div>

<div class="stat">
Active Listings<br>3
</div>

</div>

<br>

<div class="grid">

<div class="card">

<h3>Add New Service</h3>

<p>Post roommate, maid, or cook availability.</p>

<a href="add_service.php" class="btn">+ Add Service</a>

</div>

<div class="card">

<h3>My Listings</h3>

<p>Manage your posted services.</p>

<a href="../profile/my_services.php" class="btn">View Listings</a>

</div>

<div class="card">

<h3>Chat</h3>

<p>Talk with users and service providers.</p>

<a href="chat.php" class="btn">Open Chat</a>

</div>

</div>

</div>

</body>
</html>