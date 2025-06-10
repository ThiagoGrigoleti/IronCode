<?php

$cpf = $_POST['cpf'] ?? '';
$cpf_sanitized = preg_replace('/[^0-9]/', '', $cpf);
if (preg_match('/^\d{11}$/', $cpf_sanitized)) {
    
    $is_valid = true; 
    if ($is_valid) {
        echo "CPF válido: " . htmlspecialchars($cpf_sanitized);
    } else {
        echo "CPF inválido.";
    }
} else {
    echo "CPF deve conter 11 dígitos.";
}
?>