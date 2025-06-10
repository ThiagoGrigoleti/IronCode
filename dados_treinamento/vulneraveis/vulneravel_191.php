<?php
$group = $_GET['group'];
$query = "SELECT $group, COUNT(*) FROM orders GROUP BY $group";
$result = mysqli_query($conn, $query);
?>