<?php

$pdo = new PDO('mysql:host=localhost;dbname=app', 'user', getenv('DB_PASSWORD'));
$stmt = $pdo->prepare("DELETE FROM temporary_data WHERE created_at < DATE_SUB(NOW(), INTERVAL 7 DAY)");
$stmt->execute();
echo "Dados antigos limpos: " . $stmt->rowCount() . " registros removidos.";
?>