<?php

$barcode = $_POST['barcode'] ?? '';
$barcode_sanitized = preg_replace('/[^0-9]/', '', $barcode);
if (preg_match('/^\d{13}$/', $barcode_sanitized)) {
    echo "Código de barras válido: " . htmlspecialchars($barcode_sanitized);
} else {
    echo "Código de barras inválido. Deve conter 13 dígitos.";
}
?>