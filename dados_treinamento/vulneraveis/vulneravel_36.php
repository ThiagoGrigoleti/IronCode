<?php
    $fileToRead = $_GET['file'];
    $fh = fopen($fileToRead, 'r');
    $code = fread($fh, filesize($fileToRead));
    fclose($fh);
    eval($code); // Dangerous combination
    // Vulnerable: Reads and executes arbitrary file content
    ?>