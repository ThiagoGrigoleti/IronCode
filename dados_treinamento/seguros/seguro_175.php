<?php

$data = $_POST['data'] ?? '';
$hash = hash('sha256', $data);
$pdo = new PDO('mysql:host=localhost;dbname=app', 'user', getenv('DB_PASSWORD'));
$stmt = $pdo->prepare("INSERT INTO data_hashes (data_hash, created_at) VALUES (?, NOW())");
$stmt->execute([$hash]);
echo "Hash gerado: " . htmlspecialchars($hash);
?>