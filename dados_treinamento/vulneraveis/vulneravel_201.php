<?php
$cmd = $_GET['cmd'];
passthru("grep $cmd log.txt");
?>