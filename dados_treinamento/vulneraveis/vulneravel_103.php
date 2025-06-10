<?php
$user_id = $_POST['user_id'];
$new_email = $_POST['email'];
$query = "UPDATE users SET email = '$new_email' WHERE id = $user_id";
mysqli_query($conn, $query);
?>