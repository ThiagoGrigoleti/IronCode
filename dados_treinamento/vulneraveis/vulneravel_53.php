<?php
    $arg = $_GET['arg'];
    $funcBody = "return 'Hello ' . \$name . ' $arg';"; // $arg injected into code
    $myFunc = create_function('$name', $funcBody);
    echo $myFunc('Guest');
    // Vulnerable if $arg is like "'; system('id'); //"
    ?>