<?php
    // If site is HTTPS but session.cookie_secure is not set to true (or via session_set_cookie_params)
    session_start();
    // Cookie can be sent over HTTP if secure flag is missing
    ?>