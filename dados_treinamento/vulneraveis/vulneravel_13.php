<?php
    $searchTerm = $_GET['query'];
    echo "<script>var searchQuery = '$searchTerm'; console.log(searchQuery);</script>";
    // Vulnerable: Input directly into JS block
    ?>