<?php

// 36. Criptografia Simétrica com OpenSSL (AES-256-GCM)
$data = 'Informação secreta';
$key = random_bytes(32);
$iv = random_bytes(openssl_cipher_iv_length('aes-256-gcm'));
$encrypted = openssl_encrypt($data, 'aes-256-gcm', $key, 0, $iv, $tag);
