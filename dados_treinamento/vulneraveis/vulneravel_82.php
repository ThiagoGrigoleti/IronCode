<?php
    $id = $_GET['id']; // e.g., '
    $conn = mysqli_connect("localhost", "user", "badpassword", "db");
    // If connection fails or query is malformed, detailed error might be shown to user
    $result = mysqli_query($conn, "SELECT * FROM products WHERE id = $id");
    if (!$result) {
        die("MySQL Error: " . mysqli_error($conn)); // Exposes SQL error
    }
    ?>