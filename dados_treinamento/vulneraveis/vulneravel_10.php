<?php
    // First request: Store malicious input
    $username = $_POST['username']; // e.g., "admin' --"
    $conn = mysqli_connect("localhost", "user", "password", "database");
    mysqli_query($conn, "UPDATE users SET last_login_ip = '$username' WHERE id = 1");

    // Second request: Vulnerable query uses the stored malicious data
    $details = mysqli_query($conn, "SELECT * FROM audit_log WHERE ip_address = (SELECT last_login_ip FROM users WHERE id = 1)");
    // Vulnerable: The data retrieved from DB is used unsafely
    ?>