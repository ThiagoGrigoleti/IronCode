<?php
    $customHeaderValue = $_GET['header_val']; // e.g. "value\r\nLocation: [http://evil.com](http://evil.com)"
    header("X-Custom-Header: " . $customHeaderValue);
    // Can lead to response splitting, XSS, etc.
    ?>