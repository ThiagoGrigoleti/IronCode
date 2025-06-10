<?php

session_start();
$max_attempts = 5;
$lockout_time = 900;
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if (!isset($_SESSION['login_attempts'])) {
    $_SESSION['login_attempts'] = 0;
    $_SESSION['lockout_time'] = 0;
}

if ($_SESSION['login_attempts'] >= $max_attempts && time() < $_SESSION['lockout_time']) {
    die("Conta bloqueada. Tente novamente em " . ($_SESSION['lockout_time'] - time()) . " segundos.");
}
$pdo = new PDO('mysql:host=localhost;dbname=test', 'user', getenv('DB_PASSWORD'));
$stmt = $pdo->prepare("SELECT password_hash FROM users WHERE username = ?");
$stmt->execute([$username]);
$user = $stmt->fetch();
if ($user && password_verify($password, $user['password_hash'])) {
    $_SESSION['login_attempts'] = 0;
    $_SESSION['logged_in'] = true;
    echo "Login bem-sucedido.";
} else {
    $_SESSION['login_attempts']++;
    if ($_SESSION['login_attempts'] >= $max_attempts) {
        $_SESSION['lockout_time'] = time() + $lockout_time;
    }
    echo "Credenciais inválidas. Tentativas restantes: " . ($max_attempts - $_SESSION['login_attempts']);
}
?>