<?php
    $imageUrl = $_GET['image_url']; // e.g. [http://127.0.0.1:8080/admin](http://127.0.0.1:8080/admin)
    $imageContent = file_get_contents($imageUrl); // Internal port scan possible
    // process imageContent...
    ?>