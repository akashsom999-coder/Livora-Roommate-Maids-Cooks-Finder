<!DOCTYPE html>
<html>
<head>
<title>Admin Login - Livora</title>
<link rel="stylesheet" href="../style/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="auth-page">

<?php
session_start();
include("../database/config.php");

$error = "";

if (isset($_SESSION['admin_id'])) {
    header("Location: admin_dashboard.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Please fill in all fields.";
    } else {
        // Query for admin role
        $query = "SELECT * FROM users WHERE email = '$email' AND role = 'admin'";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) == 1) {
            $user = mysqli_fetch_assoc($result);
            if (password_verify($password, $user['password'])) {
                $_SESSION['admin_id'] = $user['id'];
                $_SESSION['admin_name'] = $user['name'];
                $_SESSION['admin_email'] = $user['email'];
                header("Location: admin_dashboard.php");
                exit();
            } else {
                $error = "Invalid admin credentials.";
            }
        } else {
            $error = "Invalid admin credentials.";
        }
    }
}
?>

<div class="container">

<h2 style="text-align:center;">Admin Login</h2>

<div class="form-box">

<?php if ($error): ?>
    <div style="background: #fee2e2; color: #dc2626; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center;">
        <i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?>
    </div>
<?php endif; ?>

<form method="POST" action="">

<div class="input-group">
    <label for="email"><i class="fas fa-envelope"></i> Admin Email</label>
    <input type="email" id="email" name="email" placeholder="admin@livora.com" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
</div>

<div class="input-group">
    <label for="password"><i class="fas fa-lock"></i> Password</label>
    <input type="password" id="password" name="password" placeholder="Enter password" required>
</div>

<input type="submit" value="Admin Login" class="btn">

</form>

</div>

<p style="text-align:center; margin-top:20px;">Back to <a href="../frontend/index.php" style="color: var(--primary);">Home</a></p>

</div>

</body>
</html>
