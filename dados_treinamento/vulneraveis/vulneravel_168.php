<?php
$input = $_GET['input'];
$output = `grep $input access.log`;
echo $output;
?>