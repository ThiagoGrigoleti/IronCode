<?php

session_start();
$resource_id = $_GET['resource_id'] ?? 0;
$user_id = $_SESSION['user_id'] ?? 0;
$pdo = new PDO('mysql:host=localhost;dbname=app', 'user', getenv('DB_PASSWORD'));
$stmt = $pdo->prepare("SELECT permission FROM user_permissions WHERE user_id = ? AND resource_id = ?");
$stmt->execute([$user_id, $resource_id]);
if ($stmt->fetchColumn() === 'read') {
    echo "Permissão de leitura concedida.";
} else {
    http_response_code(403);
    echo "Acesso negado.";
}
?>