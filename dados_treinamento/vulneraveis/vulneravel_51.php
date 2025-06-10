<?php
    $code = $_GET['code'];
    eval($code); // Highly dangerous
    // e.g., ?code=phpinfo(); or ?code=system('ls');
    ?>