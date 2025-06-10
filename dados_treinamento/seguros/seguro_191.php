<?php

$old_key = $_POST['old_key'] ?? '';
$new_key = bin2hex(random_bytes(32));
$pdo = new PDO('mysql:host=localhost;dbname=api', 'user', getenv('DB_PASSWORD'));
$stmt = $pdo->prepare("UPDATE api_keys SET key_hash = ?, updated_at = NOW() WHERE key_hash = ?");
$stmt->execute([hash('sha256', $new_key), hash('sha256', $old_key)]);
echo "Nova chave API gerada: " . htmlspecialchars($new_key);
?>