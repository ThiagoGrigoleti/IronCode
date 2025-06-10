<?php
    if(isset($_FILES['payload'])) {
        // e.g. filename = shell.php%00.jpg
        $target_path = "uploads/" . basename( $_FILES['payload']['name']);
        move_uploaded_file($_FILES['payload']['tmp_name'], $target_path); // Null byte truncates filename
    }
    ?>