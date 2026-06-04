<!DOCTYPE html>
<html>
<head>
<title>User Profile</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<?php include("navbar.php"); ?>

<div class="container">

<h2>User Profile</h2>

<div class="grid">

<div class="card">

<img src="images/user.png" style="width:150px;border-radius:50%;">

<h3>Vedansh Soam</h3>

<p><b>Email:</b> vedansh@email.com</p>

<p><b>Phone:</b> 9876543210</p>

<p><b>City:</b> Chandigarh</p>

<a href="edit_profile.php" class="btn">Edit Profile</a>

</div>

<div class="card">

<h3>Account Information</h3>

<p>Member since: 2026</p>

<p>Total Services Posted: 3</p>

<p>Messages: 12</p>

<a href="my_services.php" class="btn">My Services</a>

</div>

</div>

</div>

</body>
</html>