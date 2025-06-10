<?php

// 31. Usando um Cookie HttpOnly
setcookie('session_id', 'valor_seguro', [
    'expires' => time() + 3600,
    'path' => '/',
    'domain' => 'example.com',
    'secure' => true,
    'httponly' => true,
    'samesite' => 'Lax'
]);
