<?php
    $command = $_GET['cmd'];
    passthru("ls " . $command);
    // Vulnerable: User supplies part of the ls command
    ?>