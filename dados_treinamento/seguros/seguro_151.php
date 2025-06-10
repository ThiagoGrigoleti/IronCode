<?php

session_start();
$user_id = $_SESSION['user_id'] ?? 0;
$action = $_POST['action'] ?? '';
$pdo = new PDO('mysql:host=localhost;dbname=logs', 'user', getenv('DB_PASSWORD'));
$stmt = $pdo->prepare("INSERT INTO user_logs (user_id, action, created_at) VALUES (?, ?, NOW())");
$stmt->execute([$user_id, $action]);
echo "Ação registrada.";
?>