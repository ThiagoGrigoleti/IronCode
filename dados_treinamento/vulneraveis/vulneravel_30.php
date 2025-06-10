<?php
    $cmdArg = str_replace(";", "", $_GET['arg']); // Simple filter
    exec("some_command " . $cmdArg); // Vulnerable if other metacharacters like `|` or `&&` are used
    ?>