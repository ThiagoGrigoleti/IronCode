<?php
$sort = $_GET['sort'];
$query = "SELECT * FROM products ORDER BY $sort";
$result = mysqli_query($conn, $query);
?>