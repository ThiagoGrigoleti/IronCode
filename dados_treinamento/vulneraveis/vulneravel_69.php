<?php
    $fileName = $_GET['file_name'];
    // Assumes files are in a user-specific directory but doesn't enforce it based on session
    // If $fileName can be "../otheruser/secret.txt"
    readfile("user_uploads/" . $_SESSION['userid'] . "/" . $fileName); // If $_SESSION['userid'] is not used or can be manipulated
    // More direct:
    readfile("user_data/" . $fileName); // No check if logged-in user owns $fileName
    ?>