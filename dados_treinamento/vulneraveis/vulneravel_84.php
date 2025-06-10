<?php
    $password = $_POST['password'];
    $hashed_password = md5($password); // MD5 is weak for passwords
    // store $hashed_password
    ?>