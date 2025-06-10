<?php
    $fileName = $_GET['filename']; // e.g., ";id"
    $fileContent = "test";
    file_put_contents($fileName, $fileContent);
    // Potentially vulnerable on some systems if used later with a shell command
    // More direct:
    $cmd = "touch " . $_GET['newfile']; // e.g., "myevilfile;reboot"
    exec($cmd);
    ?>