<?php
$file = $_GET['file'];
if (substr($file, -4) == '.php') {
    include($file);
}
?>