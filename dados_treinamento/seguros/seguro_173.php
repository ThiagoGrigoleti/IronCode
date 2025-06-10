<?php

$ip = $_SERVER['REMOTE_ADDR'];
$pdo = new PDO('mysql:host=localhost;dbname=app', 'user', getenv('DB_PASSWORD'));
$stmt = $pdo->prepare("SELECT COUNT(*) FROM blocked_ips WHERE ip = ?");
$stmt->execute([$ip]);
if ($stmt->fetchColumn() > 0) {
    http_response_code(403);
    die("Acesso bloqueado.");
}
echo "Acesso permitido.";
?>