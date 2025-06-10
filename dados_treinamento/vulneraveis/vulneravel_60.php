<?php
    $func = $_GET['shutdown_func']; // e.g., shell_exec
    $arg = $_GET['shutdown_arg'];   // e.g., 'cat /etc/passwd'
    register_shutdown_function($func, $arg);
    // Vulnerable: Code executed at shutdown
    ?>