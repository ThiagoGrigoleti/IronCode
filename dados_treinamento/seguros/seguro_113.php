<?php

$password = $_POST['password'] ?? '';
$hash = password_hash($password, PASSWORD_ARGON2ID, [
    'memory_cost' => 1 << 17,
    'time_cost' => 4,
    'threads' => 2
]);
echo "Senha hasheada: " . $hash;

$stored_hash = '$argon2id$v=19$m=131072,t=4,p=2$...';
if (password_verify($password, $stored_hash)) {
    echo "Senha correta.";
} else {
    echo "Senha incorreta.";
}
?>