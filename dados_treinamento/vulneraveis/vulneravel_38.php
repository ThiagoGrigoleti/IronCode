<?php
    $logFile = $_GET['log'];
    echo file_get_contents($logFile);
    // Vulnerable: Can read arbitrary files
    ?>