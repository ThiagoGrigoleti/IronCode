<?php
    // Attacker changes 'user_id' to another user's ID
    $userId = $_GET['user_id'];
    $conn = mysqli_connect("localhost", "user", "password", "database");
    $result = mysqli_query($conn, "SELECT * FROM user_profiles WHERE id = $userId");
    // Vulnerable: No check if current logged-in user is allowed to see this profile
    ?>