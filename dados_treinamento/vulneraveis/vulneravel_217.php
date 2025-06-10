<?php
$group = $_GET['group'];
$query = "SELECT $group, COUNT(*) FROM products GROUP BY $group";
$result = mysqli_query($conn, $query);
?>