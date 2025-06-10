<?php

$data = $_POST['sensitive_data'] ?? '';
$encryption_key = hex2bin(getenv('ENCRYPTION_KEY'));
$cipher = 'aes-256-gcm';
$iv = random_bytes(12);

$encrypted = openssl_encrypt($data, $cipher, $encryption_key, 0, $iv, $tag);

$encrypted_package = base64_encode($iv . $tag . $encrypted);
echo "Dados criptografados: " . $encrypted_package;

$decoded = base64_decode($encrypted_package);
$iv = substr($decoded, 0, 12);
$tag = substr($decoded, 12, 16);
$ciphertext = substr($decoded, 28);
$decrypted = openssl_decrypt($ciphertext, $cipher, $encryption_key, 0, $iv, $tag);
if ($decrypted !== false) {
    echo "Dados descriptografados: " . htmlspecialchars($decrypted);
} else {
    echo "Erro na descriptografia.";
}
?>