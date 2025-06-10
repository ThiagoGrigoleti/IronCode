<?php
$term = $_GET['term'];
$query = "SELECT * FROM items WHERE name = '$term' OR description = '$term' AND active = 1";
$result = mysqli_query($conn, $query);
?>