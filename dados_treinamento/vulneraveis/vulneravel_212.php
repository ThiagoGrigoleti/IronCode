<?php
$limit = $_GET['limit'];
$query = "SELECT * FROM articles LIMIT $limit";
$result = mysqli_query($conn, $query);
?>