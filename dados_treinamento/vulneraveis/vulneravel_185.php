<?php
$content = $_POST['content'];
mysqli_query($conn, "UPDATE posts SET content = '$content' WHERE id = $post_id");
?>