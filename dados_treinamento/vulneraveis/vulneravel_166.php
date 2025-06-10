<?php
$user = $_GET['user'];
$query = "SELECT * FROM orders WHERE user_id = (SELECT id FROM users WHERE name = '$user')";
$result = mysqli_query($conn, $query);
?>