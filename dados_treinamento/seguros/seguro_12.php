<?php

// 12. Prevenção de XSS (Cross-Site Scripting) na Saída
$userInput = '<script>alert("xss");</script>';
echo htmlspecialchars($userInput, ENT_QUOTES, 'UTF-8');
