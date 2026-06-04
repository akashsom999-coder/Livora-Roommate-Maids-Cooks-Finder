<?php
session_start();
include "../database/config.php";
if(isset($_SESSION['user_id']) && isset($_POST['id'])) {
    $user_id = $_SESSION['user_id'];
    $id = (int)$_POST['id'];
    $sql = "DELETE FROM customer_requests WHERE id = $id AND user_id = $user_id";
    mysqli_query($conn, $sql);
}
echo "OK";
?>
