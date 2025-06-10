<?php
$id = $_GET['id'];
$query = "SELECT CASE WHEN id = $id THEN name ELSE 'Not found' END FROM users";
$result = mysqli_query($conn, $query);
?>