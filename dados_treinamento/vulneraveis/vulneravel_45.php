<?php
    // Server configured to treat .jpeg as PHP or weak regex check
    if (isset($_FILES['photo'])) {
        $allowed_ext = ['jpg', 'jpeg', 'png'];
        $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
        if (in_array(strtolower($ext), $allowed_ext)) {
            move_uploaded_file($_FILES['photo']['tmp_name'], "pictures/" . $_FILES['photo']['name']);
        } else {
            echo "Invalid file type.";
        }
    }
    ?>