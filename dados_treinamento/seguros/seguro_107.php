<?php

$phone = $_POST['phone'] ?? '';

$phone_sanitized = preg_replace('/[^0-9]/', '', $phone);

if (preg_match('/^\d{10,11}$/', $phone_sanitized)) {
    echo "Telefone válido: " . htmlspecialchars($phone_sanitized);
} else {
    echo "Telefone inválido. Deve conter 10 ou 11 dígitos.";
}
?>