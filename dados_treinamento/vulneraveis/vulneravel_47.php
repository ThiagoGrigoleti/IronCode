<?php
    if (isset($_FILES['img_upload'])) {
        if (getimagesize($_FILES['img_upload']['tmp_name'])) { // Checks if it's an image
            // but doesn't prevent embedded PHP in image comments if server misconfigured
            move_uploaded_file($_FILES['img_upload']['tmp_name'], "uploads/" . $_FILES['img_upload']['name']);
        } else {
            echo "Not a valid image.";
        }
    }
    ?>