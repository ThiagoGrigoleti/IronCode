<?php
$category = $_GET['category'];
$query = "SELECT name, price FROM items WHERE category = '$category'";
$result = mysqli_query($conn, $query);
?>