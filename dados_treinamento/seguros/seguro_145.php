<?php

$pdo = new PDO('mysql:host=localhost;dbname=app', 'user', getenv('DB_PASSWORD'), [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$name = $_POST['name'] ?? '';
$age = filter_var($_POST['age'] ?? 0, FILTER_VALIDATE_INT);
$stmt = $pdo->prepare("SELECT id, name FROM users WHERE name LIKE :name AND age >= :age");
$stmt->execute(['name' => "%$name%", 'age' => $age]);
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach ($users as $user) {
    echo "Usuário: " . htmlspecialchars($user['name']) . "<br>";
}
?>