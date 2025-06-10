<?php
$input = $_GET['input'];
exec("grep $input log.txt");
?>