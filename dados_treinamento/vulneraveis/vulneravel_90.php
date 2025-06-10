<?php
    $redirectTo = $_GET['url'];
    if (!empty($redirectTo)) {
        header("Location: " . $redirectTo); // Vulnerable to redirection to malicious sites
        exit;
    }
    ?>