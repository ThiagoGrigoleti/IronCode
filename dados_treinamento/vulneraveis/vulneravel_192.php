<?php
$dir = $_GET['dir'];
$handle = opendir($dir);
while ($file = readdir($handle)) {
    echo $file;
}
?>