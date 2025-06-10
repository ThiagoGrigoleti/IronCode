<?php

$zipcode = $_POST['zipcode'] ?? '';
$zipcode_sanitized = preg_replace('/[^0-9]/', '', $zipcode);
if (preg_match('/^\d{8}$/', $zipcode_sanitized)) {
    echo "CEP válido: " . htmlspecialchars($zipcode_sanitized);
} else {
    echo "CEP inválido. Deve conter 8 dígitos.";
}
?>