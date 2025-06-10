<?php
    session_start();
    if (isset($_POST['username']) && $_POST['password'] == 'adminpass') { // Simplified login
        $_SESSION['loggedin'] = true;
        $_SESSION['username'] = $_POST['username'];
        // Missing session_regenerate_id(true); vulnerable to fixation before login
    }
    ?>