<?php

// 37. Descriptografia Simétrica com OpenSSL (AES-256-GCM)
$decrypted = openssl_decrypt($encrypted, 'aes-256-gcm', $key, 0, $iv, $tag);
