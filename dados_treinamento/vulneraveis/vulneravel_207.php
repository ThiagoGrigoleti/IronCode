<?php
$search = $_GET['search'];
$query = "SELECT * FROM users WHERE CONCAT(first_name, last_name) LIKE '%$search%'";
$result = mysqli_query($conn, $query);
?>