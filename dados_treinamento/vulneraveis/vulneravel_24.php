<?php
    $dir = $_GET['directory'];
    $output = `ls -la $dir`;
    echo "<pre>$output</pre>";
    // Vulnerable: Backticks execute shell commands
    ?>