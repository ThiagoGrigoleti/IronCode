<?php
    $name = $_GET['name'];
    echo "<h1>Welcome, " . $name . "!</h1>";
    // Vulnerable: User input directly echoed
    ?>