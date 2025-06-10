<?php
    $ip = $_GET['ip'];
    system("ping -c 1 " . $ip);
    // Vulnerable: User controls part of the command
    ?>