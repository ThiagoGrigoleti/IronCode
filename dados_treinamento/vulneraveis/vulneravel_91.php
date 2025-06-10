<?php
    $isAdmin = false;
    extract($_GET); // If ?isAdmin=1 is passed, $isAdmin becomes true
    if ($isAdmin) {
        echo "Welcome Admin!";
    }
    ?>