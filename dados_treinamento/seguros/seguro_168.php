<?php

$password = $_POST['password'] ?? '';
$hashed_password = password_hash($password, PASSWORD_BCRYPT);
$pdo = new PDO('mysql:host=localhost;dbname=users', 'user', getenv('DB_PASSWORD'));
$stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
$stmt->execute([$hashed_password, $_SESSION['user_id'] ?? 0]);
echo "Senha atualizada com sucesso.";
?>