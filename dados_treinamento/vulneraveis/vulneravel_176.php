<?php
$group = $_GET['group'];
$query = "SELECT GROUP_CONCAT(name) FROM items WHERE category = '$group'";
$result = mysqli_query($conn, $query);
?>