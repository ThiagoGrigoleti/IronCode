<?php

session_start();
if (!isset($_SESSION['user_id']) || !isset($_SESSION['last_activity']) || time() - $_SESSION['last_activity'] > 1800) {
    session_unset();
    session_destroy();
    http_response_code(401);
    echo "Sessão expirada ou inválida.";
} else {
    $_SESSION['last_activity'] = time();
    echo "Sessão ativa.";
}
?>