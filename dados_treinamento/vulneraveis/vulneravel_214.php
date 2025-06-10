<?php
$email = $_POST['email'];
$user_id = $_POST['id'];
$query = "UPDATE users SET email = CONCAT('$email', domain) WHERE id = $user_id";
mysqli_query($conn, $query);
?>