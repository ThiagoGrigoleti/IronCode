<?php
    $functionName = $_GET['f']; // e.g., phpinfo
    call_user_func($functionName);
    // Vulnerable: Calls arbitrary function
    ?>