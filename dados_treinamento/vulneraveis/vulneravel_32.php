<?php
    $module = $_GET['module'];
    include_once("modules/" . $module . "/init.php");
    // Vulnerable: Path traversal can go outside 'modules'
    ?>