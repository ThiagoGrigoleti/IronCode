<?php
    $address = $_GET['address'];
    exec("wget " . $address . " -O /dev/null"); // Output not shown, but command executes
    // Vulnerable: Attacker can use out-of-band methods (e.g., HTTP request to their server)
    ?>