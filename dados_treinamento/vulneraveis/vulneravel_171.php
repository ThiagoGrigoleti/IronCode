<?php
$filter = $_GET['filter'];
$query = "SELECT COUNT(*) FROM users WHERE role = '$filter'";
$result = mysqli_query($conn, $query);
?>