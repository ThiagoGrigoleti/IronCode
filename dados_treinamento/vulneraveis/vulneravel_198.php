<?php
$input = $_GET['input'];
exec("echo $input >> log.txt");
?>