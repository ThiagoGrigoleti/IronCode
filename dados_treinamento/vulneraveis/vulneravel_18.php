<?php
    $website = $_GET['url'];
    echo "<a href='" . $website . "'>Visit Site</a>";
    // Vulnerable to javascript:alert(1)
    ?>