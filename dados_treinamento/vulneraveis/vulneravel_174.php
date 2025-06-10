<?php
$term = $_GET['term'];
$query = "SELECT * FROM products p JOIN categories c ON p.category_id = c.id WHERE p.name LIKE '%$term%'";
$result = mysqli_query($conn, $query);
?>