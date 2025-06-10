<?php
$id = $_GET['id'];
$query = "SELECT title FROM news WHERE id = '$id'";
$result = mysqli_query($conn, $query);
if (!$result) die(mysqli_error($conn));
?>