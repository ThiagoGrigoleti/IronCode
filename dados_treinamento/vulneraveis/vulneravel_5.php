<?php
    $sortBy = $_GET['sort'];
    $conn = mysqli_connect("localhost", "user", "password", "database");
    $result = mysqli_query($conn, "SELECT * FROM products ORDER BY " . $sortBy);
    // Vulnerable: User controls ORDER BY clause
    ?>