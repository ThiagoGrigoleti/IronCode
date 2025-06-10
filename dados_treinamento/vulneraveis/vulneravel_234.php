<?php
$term = $_GET['term'];
$query = "SELECT * FROM articles WHERE title LIKE '$term%'";
$result = mysqli_query($conn, $query);
?>