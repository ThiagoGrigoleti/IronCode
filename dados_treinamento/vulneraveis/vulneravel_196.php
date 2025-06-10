<?php
$status = $_POST['status'];
$user_id = $_POST['id'];
$query = "UPDATE users SET status = '$status' WHERE id = $user_id";
mysqli_query($conn, $query);
?>