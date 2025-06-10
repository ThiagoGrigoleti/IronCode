<?php
    $targetUrl = $_GET['target'];
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $targetUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $result = curl_exec($ch);
    curl_close($ch);
    echo $result;
    // Vulnerable: Makes request to arbitrary URL
    ?>