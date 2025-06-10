<?php

session_start();
$resource_id = $_GET['resource_id'] ?? 0;
$user_id = $_SESSION['user_id'] ?? 0;
$role = $_SESSION['role'] ?? 'guest';

$pdo = new PDO('mysql:host=localhost;dbname=test', 'user', getenv('DB_PASSWORD'));
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$stmt = $pdo->prepare("SELECT owner_id FROM resources WHERE id = :resource_id");
$stmt->bindParam(':resource_id', $resource_id, PDO::PARAM_INT);
$stmt->execute();
$resource = $stmt->fetch();
if ($resource && ($resource['owner_id'] == $user_id || $role === 'admin')) {
    echo "Acesso concedido ao recurso.";
} else {
    http_response_code(403);
    echo "Acesso negado.";
}
?>