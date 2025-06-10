<?php

session_start();
function generateCsrfToken()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SERVER['HTTP_X_CSRF_TOKEN'])) {
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $_SERVER['HTTP_X_CSRF_TOKEN'])) {
        http_response_code(403);
        die("Token CSRF inválido.");
    }
    echo "Requisição AJAX processada com sucesso.";
}
$csrf_token = generateCsrfToken();
echo "<script>const csrfToken = '" . htmlspecialchars($csrf_token) . "';</script>";
?>