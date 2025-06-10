<?php
    $filename = $_GET['file'];
    exec("cat " . $filename, $output);
    print_r($output);
    // Vulnerable: User input directly in command
    ?>