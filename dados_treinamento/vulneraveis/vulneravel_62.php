<?php
    // Not a direct code snippet, but conceptual:
    // If session IDs are predictable or leaked (e.g., in URL and logged)
    session_start();
    if (!isset($_SESSION['user'])) { /* redirect to login */ }
    // If an attacker can guess or steal a valid session ID
    ?>