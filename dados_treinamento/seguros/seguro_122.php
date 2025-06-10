<?php

$comment = $_POST['comment'] ?? '';
$comment_sanitized = filter_var($comment, FILTER_SANITIZE_STRING, FILTER_FLAG_STRIP_LOW | FILTER_FLAG_STRIP_HIGH);
if (strlen($comment_sanitized) <= 500 && preg_match('/^[a-zA-Z0-9\s.,!?]+$/u', $comment_sanitized)) {
    echo "Comentário válido: " . htmlspecialchars($comment_sanitized, ENT_QUOTES, 'UTF-8');
} else {
    echo "Comentário inválido ou muito longo (máximo 500 caracteres).";
}
?>