<?php
    $config = $_GET['config_file'];
    require($config);
    // Vulnerable: Arbitrary file inclusion
    ?>