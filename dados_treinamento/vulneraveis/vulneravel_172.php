<?php
$file = $_GET['file'];
if (strpos($file, '..') === false) {
    include($file);
}
?>