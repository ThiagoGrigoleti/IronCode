<?php
$filter = $_GET['filter'];
$query = "SELECT * FROM users WHERE EXISTS (SELECT 1 FROM roles WHERE role = '$filter')";
$result = mysqli_query($conn, $query);
?>