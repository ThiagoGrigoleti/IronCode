<?php

require 'vendor/autoload.php';

use Firebase\JWT\JWT;

$key = getenv('JWT_SECRET');
$payload = [
    'iss' => 'example.com',
    'sub' => 123,
    'iat' => time(),
    'exp' => time() + 3600
];
$jwt = JWT::encode($payload, $key, 'HS256');
echo "Token JWT gerado: " . $jwt;

try {
    $decoded = JWT::decode($jwt, $key, ['HS256']);
    echo "Token válido. Usuário ID: " . $decoded->sub;
} catch (Exception $e) {
    echo "Token inválido: " . $e->getMessage();
}
?>