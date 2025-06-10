<?php
$term = $_GET['term'];
$query = "SELECT * FROM products WHERE SUBSTRING(name, 1, 5) = '$term'";
$result = mysqli_query($conn, $query);
?>