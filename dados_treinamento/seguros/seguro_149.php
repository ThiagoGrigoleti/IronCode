<?php

session_start();
$user_id = $_SESSION['user_id'] ?? 0;
$token = bin2hex(random_bytes(16));
$pdo = new PDO('mysql:host=localhost;dbname=users', 'user', getenv('DB_PASSWORD'));
$stmt = $pdo->prepare("INSERT INTO password_resets (user_id, token, expires_at) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 1 HOUR))");
$stmt->execute([$user_id, hash('sha256', $token)]);
echo "Token gerado: " . htmlspecialchars($token);
?>