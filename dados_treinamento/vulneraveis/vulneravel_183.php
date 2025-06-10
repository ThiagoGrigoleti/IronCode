<?php
$file = $_GET['file'];
$handle = popen("cat $file", 'r');
?>