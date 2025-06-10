<?php
    if (isset($_FILES['document'])) {
        if ($_FILES['document']['type'] == "application/pdf") { // MIME type can be spoofed
            move_uploaded_file($_FILES['document']['tmp_name'], "docs/" . $_FILES['document']['name']);
        } else {
            echo "Only PDF files allowed.";
        }
    }
    ?>