<?php
$message = $_POST['message'];
mysqli_query($conn, "INSERT INTO messages (content) VALUES ('$message')");
?>