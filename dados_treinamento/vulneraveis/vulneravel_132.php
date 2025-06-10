<?php
$id = $_POST['id'];
$query = "DELETE FROM posts WHERE id = $id";
mysqli_query($conn, $query);
?>