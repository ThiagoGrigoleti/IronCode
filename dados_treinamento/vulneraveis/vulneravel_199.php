<?php
$search = $_GET['search'];
$query = "SELECT * FROM items WHERE description LIKE '%$search'";
$result = mysqli_query($conn, $query);
?>