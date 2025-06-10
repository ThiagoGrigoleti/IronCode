<?php
$comment = $_POST['comment'];
mysqli_query($conn, "INSERT INTO forum_posts (content) VALUES ('$comment')");
?>