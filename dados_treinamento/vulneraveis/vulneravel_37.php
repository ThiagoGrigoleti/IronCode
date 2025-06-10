<?php
    $template = $_GET['template']; // e.g., ../../../etc/passwd%00
    include($template . ".html.php");
    // Vulnerable in PHP < 5.3.4
    ?>