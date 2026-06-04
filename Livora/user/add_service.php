<?php
session_start();
if(!isset($_SESSION['user_id'])) {
  header('Location: ../auth/login.php');
  exit;
}
include '../database/config.php';

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
  $name = mysqli_real_escape_string($conn, trim($_POST['name']));
  $stype = strtolower(trim($_POST['service_type']));
  $type = ($stype == 'roommate') ? 'roommate' : $stype; // normalize
  $city = mysqli_real_escape_string($conn, trim($_POST['city']));
  $phone = trim($_POST['phone']);
  $price = trim($_POST['price']);
  $description = mysqli_real_escape_string($conn, trim($_POST['description']));
  $user_id = $_SESSION['user_id'];

  $default_img = ($type == 'cook') ? '../Images/cook.jpg' : (($type == 'maid') ? '../Images/maid.jpg' : '../Images/roommate.jpg');
  $image_path = $default_img;

  if(!empty($_FILES['image']['name'])){
    $target_dir = "Images/uploads/";
    $file_extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
    if(in_array($file_extension, ['jpg','jpeg','png','gif'])){
      $new_filename = $user_id . '_' . time() . '.' . $file_extension;
      $target_file = $target_dir . $new_filename;
      if(move_uploaded_file($_FILES['image']['tmp_name'], $target_file)){
        $image_path = $target_file;
      }
    }
  }

  $sql = "INSERT INTO services (user_id, type, name, city, phone, price, description, image_path) VALUES ('$user_id', '$type', '$name', '$city', '$phone', '$price', '$description', '$image_path')";

  if(mysqli_query($conn, $sql)){
    $success = 'Service added successfully!';
    header('Refresh:1; url=../profile/my_services.php');
  } else {
    $error = 'Error: ' . mysqli_error($conn);
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Service - Livora</title>
  <link rel="stylesheet" href="../style/style.css">
</head>
<body>
  <?php include '../frontend/navbar.php'; ?>

  <div class="container">
    <h2>Add New Service</h2>
    <?php if($error) echo '<div class="alert error">'.$error.'</div>'; ?>
    <?php if($success) echo '<div class="alert success">'.$success.'</div>'; ?>

    <form method="POST" enctype="multipart/form-data" class="form-box">
      <label>Name *</label>
      <input type="text" name="name" required value="<?php echo isset($_POST['name']) ? $_POST['name'] : ''; ?>">

      <label>Service Type *</label>
      <select name="service_type" required>
        <option value="roommate">Roommate</option>
        <option value="maid">Maid</option>
        <option value="cook">Cook</option>
      </select>

      <label>City *</label>
      <input type="text" name="city" required>

      <label>Phone</label>
      <input type="tel" name="phone">

      <label>Price (e.g. ₹5000/mo)</label>
      <input type="text" name="price">

      <label>Description</label>
      <textarea name="description" rows="4"></textarea>

      <label>Photo (optional)</label>
      <input type="file" name="image" accept="image/*">

      <button type="submit" class="btn btn-primary">Add Service</button>
    </form>
  </div>
</body>
</html>
