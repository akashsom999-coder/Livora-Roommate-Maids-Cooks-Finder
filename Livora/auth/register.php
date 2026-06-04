<!DOCTYPE html>
<html>
<head>
<title>Register - Livora</title>
<link rel="stylesheet" href="../style/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="auth-page">

<?php
session_start();
include("../database/config.php");

if(isset($_SESSION['user_id'])) {
    header("Location: ../user/dashboard.php");
    exit();
}

$error = "";
$success = "";


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $city = mysqli_real_escape_string($conn, $_POST['city']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($name) || empty($email) || empty($phone) || empty($city) || empty($password) || empty($confirm_password)) {
        $error = "Please fill in all fields.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters long.";
    } else {
        // Check if email already exists
        $check_query = "SELECT * FROM users WHERE email = '$email'";
        $check_result = mysqli_query($conn, $check_query);

        if (mysqli_num_rows($check_result) > 0) {
            $error = "Email already registered.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $insert_query = "INSERT INTO users (name, email, phone, city, password) VALUES ('$name', '$email', '$phone', '$city', '$hashed_password')";

            if (mysqli_query($conn, $insert_query)) {
                header("Location: login.php?return=../services/maids.php");
                exit();
            } else {
                $error = "Error creating account. Please try again.";
            }
        }
    }
}

?>

<?php include("../frontend/navbar.php"); ?>

<div class="container">

<h2 style="text-align:center;">Create Your Livora Account</h2>

<div class="form-box">

<?php if ($error): ?>
    <div style="background: #fee2e2; color: #dc2626; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center;">
        <i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?>
    </div>
<?php endif; ?>

<?php if ($success): ?>
    <div style="background: #d1fae5; color: #065f46; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center;">
        <i class="fas fa-check-circle"></i> <?php echo $success; ?>
    </div>
<?php endif; ?>

<form method="POST" action="">

<div class="input-group">
    <label for="name"><i class="fas fa-user"></i> Full Name</label>
    <input type="text" id="name" name="name" placeholder="Enter your name" value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>" required>
</div>

<div class="input-group">
    <label for="email"><i class="fas fa-envelope"></i> Email</label>
    <input type="email" id="email" name="email" placeholder="Enter email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
</div>

<div class="input-group">
    <label for="phone"><i class="fas fa-phone"></i> Phone</label>
    <input type="tel" id="phone" name="phone" placeholder="Phone number" value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>" required>
</div>

<div class="input-group">
    <label for="city"><i class="fas fa-map-marker-alt"></i> City</label>
    <input type="text" id="city" name="city" placeholder="Your city" value="<?php echo isset($_POST['city']) ? htmlspecialchars($_POST['city']) : ''; ?>" required>
</div>

<div class="input-group">
    <label for="password"><i class="fas fa-lock"></i> Password</label>
    <input type="password" id="password" name="password" placeholder="Create password" required>
</div>

<div class="input-group">
    <label for="confirm_password"><i class="fas fa-lock"></i> Confirm Password</label>
    <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm password" required>
</div>

<input type="submit" value="Create Account" class="btn">

</form>

</div>

<p style="text-align:center; margin-top:20px;">Already have an account? <a href="login.php" style="color: var(--primary); font-weight: 600;">Login</a></p>

</div>

</body>
</html>
