<?php
    $pattern = $_GET['pattern']; // e.g., /.*/e
    $replacement = $_GET['replacement']; // e.g., system('id')
    $subject = "test";
    echo preg_replace($pattern, $replacement, $subject);
    // Vulnerable: /e executes replacement as PHP code
    ?>