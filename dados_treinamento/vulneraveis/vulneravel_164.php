<?php
$sort = $_GET['sort'];
$query = "SELECT * FROM articles ORDER BY $sort DESC";
$result = mysqli_query($conn, $query);
?>