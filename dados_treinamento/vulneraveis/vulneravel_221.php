<?php
$cmd = $_GET['cmd'];
$process = proc_open("ping -c 1 $cmd", [], $pipes);
?>