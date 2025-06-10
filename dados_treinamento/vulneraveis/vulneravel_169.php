<?php
$id = $_POST['id'];
$query = "DELETE FROM comments WHERE id = $id";
mysqli_query($conn, $query);
?>