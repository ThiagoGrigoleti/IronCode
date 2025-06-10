<?php
    $id = $_GET['id'];
    $conn = mysqli_connect("localhost", "user", "password", "database");
    $result = mysqli_query($conn, "SELECT * FROM users WHERE id = " . $id);
    // Vulnerable: Direct concatenation of user input
    ?>