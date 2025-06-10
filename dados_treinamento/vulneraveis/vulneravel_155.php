<?php
$ids = $_GET['ids'];
$query = "SELECT * FROM items WHERE id IN ($ids)";
$result = mysqli_query($conn, $query);
?>