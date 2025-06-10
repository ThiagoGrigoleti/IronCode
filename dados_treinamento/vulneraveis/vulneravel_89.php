<?php
    // e.g., processing a very large user-uploaded XML/JSON without limits
    // or a loop based on user input
    $count = $_GET['iterations']; // If very large, can exhaust CPU/memory
    for ($i = 0; $i < $count; $i++) {
        // some intensive operation
        str_repeat("a", 10000);
    }
    ?>