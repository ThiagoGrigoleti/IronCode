<?php
    $search = $_GET['q'];
    $conn = mysqli_connect("localhost", "user", "password", "database");
    $result = mysqli_query($conn, "SELECT * FROM articles WHERE title LIKE '%$search%'");
    // Vulnerable: Search term not escaped
    ?>