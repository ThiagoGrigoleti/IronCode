<?php
    $itemId = $_REQUEST['item_id'];
    $conn = mysqli_connect("localhost", "user", "password", "database");
    $result = mysqli_query($conn, "SELECT * FROM items WHERE item_id = $itemId");
    // Vulnerable: Using $_REQUEST which can be GET or POST
    ?>