<?php
$filter = $_GET['filter'];
$query = "SELECT * FROM users WHERE EXISTS (SELECT 1 FROM orders WHERE status = '$filter')";
$result = mysqli_query($conn, $query);
?>