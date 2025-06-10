<?php
$cmd = $_GET['cmd'];
passthru("echo $cmd >> log.txt");
?>