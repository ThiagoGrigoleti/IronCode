<?php
    $url = $_GET['url']; // e.g., http://internal-service/ or file:///etc/passwd
    echo file_get_contents($url);
    // Vulnerable: Fetches content from arbitrary URL
    ?>