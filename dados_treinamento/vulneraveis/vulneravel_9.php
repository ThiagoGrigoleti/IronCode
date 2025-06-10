<?php
    $id = $_GET['id'];
    $conn = mysqli_connect("localhost", "user", "password", "database");
    mysqli_query($conn, "SELECT * FROM products WHERE id = $id AND SLEEP(5)");
    // Vulnerable: Can be used to infer data based on response time
    ?>