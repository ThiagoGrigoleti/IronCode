<?php

$cnpj = $_POST['cnpj'] ?? '';
$cnpj_sanitized = preg_replace('/[^0-9]/', '', $cnpj);
if (preg_match('/^\d{14}$/', $cnpj_sanitized)) {
    echo "CNPJ válido: " . htmlspecialchars($cnpj_sanitized);
} else {
    echo "CNPJ inválido. Deve conter 14 dígitos.";
}
?>