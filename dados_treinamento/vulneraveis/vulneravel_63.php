<?php
    session_start();
    $_SESSION['user_password_temp'] = $_POST['password']; // Bad practice
    error_log("User session: " . print_r($_SESSION, true)); // Password might be logged
    ?>