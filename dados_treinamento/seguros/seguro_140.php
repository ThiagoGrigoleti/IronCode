<?php

$user_id = $_SESSION['user_id'] ?? 0;
$secret = getenv('TOKEN_SECRET');
$token = hash_hmac('sha256', $user_id . time(), $secret);
$pdo = new PDO('mysql:host=localhost;dbname=users', 'user', getenv('DB_PASSWORD'));
$stmt = $pdo->prepare("INSERT INTO password_resets (user_id, token, expires_at) VALUES (?, ?, ?)");
$expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
$stmt->execute([$user_id, $token, $expires]);
echo "Token de redefinição: " . htmlspecialchars($token);
?>