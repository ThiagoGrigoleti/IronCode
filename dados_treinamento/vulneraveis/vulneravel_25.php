<?php
    $host = $_GET['host'];
    echo shell_exec("nslookup " . $host);
    // Vulnerable: Unsanitized input to nslookup
    ?>