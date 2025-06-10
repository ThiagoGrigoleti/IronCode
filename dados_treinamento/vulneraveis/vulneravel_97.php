<?php
    if (isset($_FILES['zipfile'])) {
        $zip = new ZipArchive;
        $res = $zip->open($_FILES['zipfile']['tmp_name']);
        if ($res === TRUE) {
            // No sanitization of filenames inside zip
            $zip->extractTo('uploads/'); // If zip contains ../../etc/passwd
            $zip->close();
            echo 'Zip extracted.';
        }
    }
    ?>