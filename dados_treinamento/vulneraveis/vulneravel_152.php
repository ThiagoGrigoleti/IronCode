<?php
$bio = $_POST['bio'];
$user_id = $_POST['id'];
$query = "UPDATE profiles SET bio = '$bio' WHERE user_id = $user_id";
mysqli_query($conn, $query);
?>