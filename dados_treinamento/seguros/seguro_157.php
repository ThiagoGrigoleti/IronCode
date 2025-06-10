<?php

$card = $_POST['card'] ?? '';
$card_sanitized = preg_replace('/[^0-9]/', '', $card);
if (preg_match('/^\d{16}$/', $card_sanitized)) {
    echo "Número de cartão válido: " . htmlspecialchars(substr($card_sanitized, -4));
} else {
    echo "Número de cartão inválido.";
}
?>