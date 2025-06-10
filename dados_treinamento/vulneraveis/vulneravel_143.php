<?php
$price = $_GET['price'];
$query = "SELECT * FROM products WHERE price < $price";
$result = mysqli_query($conn, $query);
?>