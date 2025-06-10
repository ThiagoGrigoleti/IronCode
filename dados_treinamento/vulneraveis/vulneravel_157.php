<?php
$file = $_GET['file'];
shell_exec("cat $file | grep error");
?>