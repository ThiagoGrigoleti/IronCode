<?php
    $resetLink = "https://" . $_SERVER['HTTP_HOST'] . "/reset.php?token=123";
    // If HTTP_HOST is controlled by attacker, they can craft the reset link.
    // mail($userEmail, "Password Reset", "Click here: " . $resetLink);
    echo "Reset link: " . $resetLink;
    ?>