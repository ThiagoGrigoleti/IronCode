<?php
    $scriptToShow = $_GET['script_path'];
    highlight_file($scriptToShow);
    // Vulnerable: Shows source code of arbitrary files
    ?>