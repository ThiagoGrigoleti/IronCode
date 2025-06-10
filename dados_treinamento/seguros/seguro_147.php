<?php

$api_key = $_SERVER['HTTP_X_API_KEY'] ?? '';
$pdo = new PDO('mysql:host=localhost;dbname=api', 'user', getenv('DB_PASSWORD'));
$stmt = $pdo->prepare("SELECT user_id FROM api_keys WHERE key_hash = ? AND active = 1");
$stmt->execute([hash('sha256', $api_key)]);
if ($stmt->fetch()) {
    echo "Autenticação API bem-sucedida.";
} else {
    http_response_code(401);
    echo "Chave API inválida.";
}
?>