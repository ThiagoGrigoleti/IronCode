<?php

require_once 'vendor/autoload.php';
use Firebase\JWT\JWT;
$jwt = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
$key = getenv('JWT_SECRET');
try {
    $decoded = JWT::decode($jwt, $key, ['HS256']);
    echo "Token JWT válido para usuário ID: " . htmlspecialchars($decoded->sub);
} catch (Exception $e) {
    http_response_code(401);
    echo "Token JWT inválido.";
}
?>