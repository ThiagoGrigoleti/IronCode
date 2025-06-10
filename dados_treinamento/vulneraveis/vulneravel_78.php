<?php
    $resource = $_GET['resource']; // e.g. [http://evil.com/secrets](http://evil.com/secrets)
    $handle = fopen($resource, "rb");
    fpassthru($handle);
    fclose($handle);
    // Vulnerable: Opens and streams data from arbitrary URL
    ?>