<?php
    $conn = mysqli_connect("localhost", "user", "password", "database");
    if (isset($_POST['profile_bio'])) {
        $bio = $_POST['profile_bio'];
        mysqli_query($conn, "UPDATE users SET bio = '$bio' WHERE id = 1"); // Storing
    }
    $result = mysqli_query($conn, "SELECT bio FROM users WHERE id = 1");
    $userData = mysqli_fetch_assoc($result);
    echo "<div>" . $userData['bio'] . "</div>"; // Displaying
    // Vulnerable: Data from DB echoed raw
    ?>