<?php
    $text = $_GET['text']; // e.g. phpinfo()
    // mb_regex_encoding('UTF-8'); This might be needed
    echo mb_ereg_replace("^(.*)$", "\\1", $text, "e");
    // Vulnerable: 'e' option executes replacement
    ?>