<?php

$cpf = $_POST['cpf'] ?? '';
$cpf_sanitized = preg_replace('/[^0-9]/', '', $cpf);
if (preg_match('/^\d{11}$/', $cpf_sanitized)) {
    echo "CPF válido: " . htmlspecialchars($cpf_sanitized);
} else {
    echo "CPF inválido. Deve conter 11 dígitos.";
}
?>