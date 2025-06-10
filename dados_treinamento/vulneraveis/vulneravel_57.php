<?php
    $func = $_GET['callback']; // e.g., system
    $param = $_GET['param'];   // e.g., ls
    call_user_func_array($func, [$param]);
    // Vulnerable: Calls arbitrary function with arbitrary parameter
    ?>