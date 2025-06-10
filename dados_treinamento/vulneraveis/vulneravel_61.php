<?php
    if (isset($_GET['PHPSESSID'])) {
        session_id($_GET['PHPSESSID']); // Attacker can set victim's session ID
    }
    session_start();
    $_SESSION['logged_in'] = true;
    ?>