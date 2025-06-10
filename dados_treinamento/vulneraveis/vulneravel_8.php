<?php
    $userId = $_GET['user_id']; // e.g., "1 OR 1=1"
    $conn = mysqli_connect("localhost", "user", "password", "database");
    $result = mysqli_query($conn, "SELECT * FROM logs WHERE user_id = " . (int)$userId);
    // Potentially vulnerable if casting is not strictly enforced or type juggling occurs before a different vulnerable query
    ?>