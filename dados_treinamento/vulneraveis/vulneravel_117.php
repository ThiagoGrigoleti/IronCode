<?php
$search = $_GET['q'];
$query = "SELECT * FROM items WHERE CONCAT(name, description) LIKE '%$search%'";
$result = mysqli_query($conn, $query);
?>