<?php
$term = $_GET['term'];
$query = "SELECT * FROM products WHERE name = '$term' OR category = '$term'";
$result = mysqli_query($conn, $query);
?>