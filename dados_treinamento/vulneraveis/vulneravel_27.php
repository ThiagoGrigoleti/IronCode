<?php
    $scriptName = $_GET['script'];
    $handle = popen("/usr/bin/perl " . $scriptName, "r");
    // Vulnerable if $scriptName can inject shell metacharacters
    ?>