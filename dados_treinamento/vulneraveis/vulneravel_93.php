<?php
    $inputPass = $_GET['pass']; // User sends "0e12345"
    $storedHash = "0e98765"; // A hash that evaluates to 0 in scientific notation
    if ($inputPass == $storedHash) { // '0e12345' == '0e98765' evaluates to TRUE due to type juggling
        echo "Login successful!";
    } else {
        echo "Login failed.";
    }
    ?>