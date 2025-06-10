<?php
    $page = $_GET['page'];
    include($page . ".php");
    // Vulnerable: include('..%2F..%2Fetc%2Fpasswd')
    ?>