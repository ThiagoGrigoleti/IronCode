<?php
    ini_set('display_errors', 1); // Should be Off in production
    error_reporting(E_ALL);
    include("non_existent_file.php"); // Will show full path
    ?>