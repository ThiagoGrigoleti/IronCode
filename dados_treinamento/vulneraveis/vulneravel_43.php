<?php
    if (isset($_FILES['image'])) {
        if (strpos($_FILES['image']['name'], ".jpg") !== false) { // Allows shell.php.jpg
            move_uploaded_file($_FILES['image']['tmp_name'], "images/" . $_FILES['image']['name']);
        } else {
            echo "Only JPG allowed.";
        }
    }
    ?>