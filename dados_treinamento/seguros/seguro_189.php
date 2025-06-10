<?php

$severity = $_POST['severity'] ?? 'info';
$message = $_POST['message'] ?? '';
$pdo = new PDO('mysql:host=localhost;dbname=logs', 'user', getenv('DB_PASSWORD'));
$stmt = $pdo->prepare("INSERT INTO system_logs (severity, message, created_at) VALUES (?, ?, NOW())");
$stmt->execute([$severity, $message]);
echo "Log registrado com severidade: " . htmlspecialchars($severity);
?>