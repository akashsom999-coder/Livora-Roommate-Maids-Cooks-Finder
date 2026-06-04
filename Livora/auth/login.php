<!DOCTYPE html>
<html>
<head>
<title>Login - Livora</title>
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


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Please fill in all fields.";
    } else {
        $query = "SELECT * FROM users WHERE email = '$email'";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) == 1) {
            $user = mysqli_fetch_assoc($result);
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                $return = isset($_GET['return']) ? $_GET['return'] : '../user/dashboard.php';
                header("Location: " . $return);
                exit();

            } else {
                $error = "Invalid email or password.";
            }
        } else {
            $error = "Invalid email or password.";
        }
    }
}
?>

<?php include("../frontend/navbar.php"); ?>

<div class="container">

<h2 style="text-align:center;">Login to Livora</h2>

<div class="form-box">

<?php if ($error): ?>
    <div style="background: #fee2e2; color: #dc2626; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center;">
        <i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?>
    </div>
<?php endif; ?>

<form method="POST" action="">

<div class="input-group">
    <label for="email"><i class="fas fa-envelope"></i> Email</label>
    <input type="email" id="email" name="email" placeholder="Enter your email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
</div>

<div class="input-group">
    <label for="password"><i class="fas fa-lock"></i> Password</label>
    <input type="password" id="password" name="password" placeholder="Enter password" required>
</div>

<div class="form-options">
    <label style="display: flex; align-items: center; font-weight: normal;">
        <input type="checkbox" name="remember" style="margin-right: 8px;"> Remember me
    </label>
    <a href="#" style="color: var(--primary); text-decoration: none;">Forgot password?</a>
</div>

<input type="submit" value="Login Now" class="btn">

</form>

<p style="text-align: center; margin-top: 25px;">
    New user? <a href="register.php" style="color: var(--primary); font-weight: 600;">Register Here</a>
</p>

</div>

</div>

</body>
</html>
