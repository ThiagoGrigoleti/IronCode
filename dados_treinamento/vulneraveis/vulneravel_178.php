<?php
$arg = $_GET['arg'];
$cmd = "ls " . escapeshellarg($arg);
system($cmd);
?>