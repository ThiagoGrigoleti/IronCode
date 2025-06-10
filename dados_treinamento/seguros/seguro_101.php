<?php


$username = $_POST['username'] ?? '';
$username_sanitized = filter_var($username, FILTER_SANITIZE_STRING, FILTER_FLAG_STRIP_LOW | FILTER_FLAG_STRIP_HIGH);

if (strlen($username_sanitized) >= 3 && strlen($username_sanitized) <= 20 && preg_match('/^[a-zA-Z0-9_]+$/', $username_sanitized)) {
    echo "Nome de usuário válido: " . htmlspecialchars($username_sanitized);
} else {
    echo "Nome de usuário inválido. Use apenas letras, números e sublinhados, entre 3 e 20 caracteres.";
}
?>