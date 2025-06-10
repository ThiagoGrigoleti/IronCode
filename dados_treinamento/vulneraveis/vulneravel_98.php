<?php
    $secretToken = "S0m3S3cr3tT0k3nValue";
    $userToken = $_GET['token'];

    // Vulnerable comparison: exits early, execution time depends on how many leading chars match
    function insecure_compare($a, $b) {
        if (strlen($a) !== strlen($b)) return false;
        for ($i = 0; $i < strlen($a); $i++) {
            if ($a[$i] !== $b[$i]) {
                return false;
            }
        }
        return true;
    }

    if (insecure_compare($userToken, $secretToken)) {
        echo "Access granted.";
    } else {
        echo "Access denied.";
    }
    // Should use hash_equals() for constant-time comparison
    ?>