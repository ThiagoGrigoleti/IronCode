<?php
$id = $_POST['id'];
$query = "DELETE FROM orders WHERE id = $id OR status = 'pending'";
mysqli_query($conn, $query);
?>