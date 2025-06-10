<?php

$allowed_methods = ['GET', 'POST'];
if (!in_array($_SERVER['REQUEST_METHOD'], $allowed_methods)) {
    http_response_code(405);
    die("Método HTTP não permitido.");
}
echo "Método HTTP permitido.";
?>