<?php
    $username = $_GET['username'];
    $conn = mysqli_connect("localhost", "user", "password", "database");
    mysqli_query($conn, "DELETE FROM users WHERE username = '$username'");
    // Vulnerable: Unsanitized username
    ?>