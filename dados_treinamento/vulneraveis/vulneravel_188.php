<?php
$input = $_GET['input'];
shell_exec("echo $input > output.txt");
?>