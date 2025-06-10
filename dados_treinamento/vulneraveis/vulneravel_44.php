<?php
    if (isset($_FILES['user_file'])) {
        $uploadDir = "user_files/";
        // No check for ../ in filename
        move_uploaded_file($_FILES['user_file']['tmp_name'], $uploadDir . $_FILES['user_file']['name']);
    }
    ?>