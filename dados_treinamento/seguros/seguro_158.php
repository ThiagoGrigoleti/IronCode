<?php

$data = $_POST['user_data'] ?? '';
$key = hex2bin(getenv('COOKIE_KEY'));
$cipher = 'aes-256-cbc';
$iv = random_bytes(16);
$encrypted = openssl_encrypt($data, $cipher, $key, 0, $iv);
$cookie = base64_encode($iv . $encrypted);
setcookie('secure_data', $cookie, time() + 3600, '/', '', true, true);
echo "Cookie seguro definido.";
?>