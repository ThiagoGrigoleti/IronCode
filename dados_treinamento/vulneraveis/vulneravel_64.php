<?php
    session_start();
    // Assume $_SESSION['username'] was set from a tainted source initially
    $conn = mysqli_connect("localhost", "user", "password", "database");
    $result = mysqli_query($conn, "SELECT * FROM userdata WHERE user = '{$_SESSION['username']}'");
    ?>