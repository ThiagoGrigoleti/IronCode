<?php
    $serviceUrl = $_GET['service']; // e.g. [http://attacker-server.com/log_visit](http://attacker-server.com/log_visit)
    $ch = curl_init($serviceUrl);
    curl_setopt($ch, CURLOPT_NOBODY, true); // Doesn't get body, but request is made
    curl_exec($ch);
    curl_close($ch);
    echo "Request sent.";
    ?>