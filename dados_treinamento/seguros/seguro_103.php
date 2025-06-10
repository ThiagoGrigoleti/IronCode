<?php


$mysqli = new mysqli("localhost", "user_seguro", getenv('DB_PASSWORD'), "mydb");
if ($mysqli->connect_error) {
    error_log("Erro de conexão: " . $mysqli->connect_error);
    die("Erro interno. Tente novamente mais tarde.");
}

$email = $_POST['email'] ?? '';
$stmt = $mysqli->prepare("SELECT id, username FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
if ($user = $result->fetch_assoc()) {
    echo "Usuário encontrado: " . htmlspecialchars($user['username']);
} else {
    echo "Nenhum usuário com esse e-mail.";
}
$stmt->close();
$mysqli->close();
?>