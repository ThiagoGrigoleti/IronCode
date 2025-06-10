<?php
    $className = $_GET['class'];
    require_once($className . ".class.php");
    // Vulnerable: User controls filename part
    ?>