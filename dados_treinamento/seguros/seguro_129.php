<?php

session_start();
$page_id = $_GET['page_id'] ?? 0;
$user_role = $_SESSION['role'] ?? 'guest';
$pdo = new PDO('mysql:host=localhost;dbname=app', 'user', getenv('DB_PASSWORD'), [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$stmt = $pdo->prepare("SELECT access_level FROM pages WHERE id = ?");
$stmt->execute([$page_id]);
$page = $stmt->fetch();
$required_role = $page['access_level'] ?? 'admin';
if ($user_role === $required_role || $user_role === 'admin') {
    echo "Acesso concedido à página.";
} else {
    http_response_code(403);
    echo "Acesso negado.";
}
?>