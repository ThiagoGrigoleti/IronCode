<?php
    $imgSrc = $_GET['image'];
    echo "<img src='" . $imgSrc . "'>";
    // Vulnerable: Input used in an attribute
    ?>