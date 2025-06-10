<?php
    if (isset($_FILES['avatar'])) {
        move_uploaded_file($_FILES['avatar']['tmp_name'], "uploads/" . $_FILES['avatar']['name']);
        echo "File uploaded!"; // Vulnerable if .php is uploaded and server executes it
    }
    ?>
    <form method="POST" enctype="multipart/form-data">
        <input type="file" name="avatar">
        <input type="submit" value="Upload">
    </form>