<?php
    $target = $_GET['target'];
    $descriptorspec = [0 => ["pipe", "r"], 1 => ["pipe", "w"]];
    $process = proc_open("traceroute " . $target, $descriptorspec, $pipes);
    // Vulnerable: $target concatenated into command
    ?>