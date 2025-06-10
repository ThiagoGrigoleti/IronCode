<?php
$user = $_GET['user'];
$query = "SELECT * FROM profiles WHERE user_id = (SELECT id FROM users WHERE username = '$user')";
$result = mysqli_query($conn, $query);
?>