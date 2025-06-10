<?php

$to = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
$subject = filter_var($_POST['subject'] ?? '', FILTER_SANITIZE_STRING, FILTER_FLAG_STRIP_LOW);
$message = filter_var($_POST['message'] ?? '', FILTER_SANITIZE_STRING, FILTER_FLAG_STRIP_LOW);
if (filter_var($to, FILTER_VALIDATE_EMAIL) && strlen($subject) <= 100 && strlen($message) <= 1000) {
    $headers = "From: no-reply@example.com\r\nContent-Type: text/plain; charset=UTF-8\r\n";
    if (mail($to, $subject, $message, $headers)) {
        echo "E-mail enviado com sucesso.";
    } else {
        echo "Erro ao enviar o e-mail.";
    }
} else {
    echo "Dados de e-mail inválidos.";
}
?>