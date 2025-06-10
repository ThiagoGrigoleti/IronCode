<?php
    $id = $_POST['id'];
    $new_password = $_POST['password'];
    $conn = mysqli_connect("localhost", "user", "password", "database");
    mysqli_query($conn, "UPDATE users SET password = '$new_password' WHERE id = $id");
    // Vulnerable: Both variables are unsanitized
    ?>