<?php
$search = $_GET['search'];
$query = "SELECT * FROM products WHERE CONCAT_WS(' ', name, description) LIKE '%$search%'";
$result = mysqli_query($conn, $query);
?>