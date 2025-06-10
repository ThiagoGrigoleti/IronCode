<?php
    // By default, session.cookie_httponly might be 0 in php.ini
    // This code doesn't set it, relying on default which might be insecure
    session_start();
    $_SESSION['data'] = "sensitive";
    // Cookie accessible via JavaScript if httponly is false
    ?>