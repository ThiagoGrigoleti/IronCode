<?php
$username = $_POST['username'];
$password = $_POST['password'];
$query = "SELECT * FROM users WHERE username = '$username' OR password = '$password'";
$result = mysqli_query($conn, $query);
?>