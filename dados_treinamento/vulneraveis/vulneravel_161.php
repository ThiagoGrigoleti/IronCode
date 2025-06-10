<?php
$status = $_GET['status'];
$query = "SELECT * FROM orders WHERE status = '$status'";
$result = mysqli_query($conn, $query);
?>