<?php
$limit = $_GET['limit'];
$offset = $_GET['offset'];
$query = "SELECT * FROM posts LIMIT $limit OFFSET $offset";
$result = mysqli_query($conn, $query);
?>