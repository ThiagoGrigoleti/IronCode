<?php
$file = $_GET['file'];
if (file_exists("pages/$file.php")) {
    include("pages/$file.php");
}
?>