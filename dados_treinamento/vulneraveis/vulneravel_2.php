<?php
    $name = $_POST['name'];
    $email = $_POST['email'];
    $conn = mysqli_connect("localhost", "user", "password", "database");
    mysqli_query($conn, "INSERT INTO users (name, email) VALUES ('$name', '$email')");
    // Vulnerable: Variables directly in string
    ?>