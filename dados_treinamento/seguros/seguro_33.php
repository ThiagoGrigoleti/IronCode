<?php

// 33. Comparação de Strings Segura (evita timing attacks)
$storedApiKey = 'chave_secreta_armazenada';
$userApiKey = $_GET['api_key'];
if (hash_equals($storedApiKey, $userApiKey)) {
    // Chave válida
}
