<?php
    if (isset($_FILES['attachment'])) {
        $filename = $_FILES['attachment']['name']; // e.g., <img src=x onerror=alert(1)>.txt
        move_uploaded_file($_FILES['attachment']['tmp_name'], "attachments/" . $filename);
        echo "Uploaded: " . $filename; // If filename is displayed unescaped elsewhere
    }
    ?>