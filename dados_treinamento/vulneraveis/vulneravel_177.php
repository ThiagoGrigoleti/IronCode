<?php
$filename = $_FILES['file']['name'];
if (preg_match('/\.(jpg|png)$/', $filename)) {
    move_uploaded_file($_FILES['file']['tmp_name'], "uploads/$filename");
}
?>