<?php
    // Storing data
    if (isset($_POST['comment'])) {
        $comment = $_POST['comment']; // e.g., <script>alert('XSS')</script>
        file_put_contents("comments.txt", $comment . "\n", FILE_APPEND);
    }
    // Displaying data
    $comments = file_get_contents("comments.txt");
    echo nl2br($comments);
    // Vulnerable: Stored input displayed without sanitization
    ?>