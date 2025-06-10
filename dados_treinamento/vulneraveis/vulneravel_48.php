<?php
    // Vulnerable if $fileName can be ../../important_file.txt and then a script tries to delete it
    if (isset($_POST['delete_file_name'])) {
        $fileName = $_POST['delete_file_name'];
        if (file_exists("uploads/" . $fileName)) {
            unlink("uploads/" . $fileName); // Can delete files outside 'uploads' if $fileName is ../../file
        }
    }
    ?>