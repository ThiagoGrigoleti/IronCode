<?php
$param = $_GET['param'];
shell_exec("ls -l $param");
?>