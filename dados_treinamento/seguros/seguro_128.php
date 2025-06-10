<?php

$data = $_POST['sensitive_data'] ?? '';
$key = hex2bin(getenv('ENCRYPTION_KEY')); 
$cipher = 'aes-256-cbc';
$iv = random_bytes(openssl_cipher_iv_length($cipher));
$encrypted = openssl_encrypt($data, $cipher, $key, 0, $iv);
if ($encrypted !== false) {
    $encrypted_package = base64_encode($iv . $encrypted);
    echo "Dados criptografados: " . $encrypted_package;
} else {
    echo "Erro na criptografia.";
}
?>