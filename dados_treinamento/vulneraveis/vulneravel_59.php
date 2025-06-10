<?php
    $command = $_GET['cmd_to_run']; // e.g., id
    $items = [$command];
    array_map('system', $items);
    // Vulnerable: 'system' called with user input
    ?>