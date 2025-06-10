<?php

$otp = random_int(100000, 999999);
$pdo = new PDO('mysql:host=localhost;dbname=app', 'user', getenv('DB_PASSWORD'));
$stmt = $pdo->prepare("INSERT INTO otps (user_id, otp, expires_at) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 5 MINUTE))");
$stmt->execute([$_SESSION['user_id'] ?? 0, $otp]);
echo "OTP gerado: " . htmlspecialchars($otp);
?>