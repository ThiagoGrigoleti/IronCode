<?php

$redirect = $_POST['redirect'] ?? '';
if (filter_var($redirect, FILTER_VALIDATE_URL) && strpos($redirect, $_SERVER['HTTP_HOST']) !== false) {
    header("Location: $redirect");
    exit;
} else {
    echo "Redirecionamento inválido.";
}
?>