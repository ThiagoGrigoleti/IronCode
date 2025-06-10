<?php

$password = $_POST['password'] ?? '';
$hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
echo "Senha hasheada: " . $hash;
$stored_hash = '$2y$12$...'; 
if (password_verify($password, $stored_hash)) {
    if (password_needs_rehash($stored_hash, PASSWORD_BCRYPT, ['cost' => 12])) {
        $new_hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
        
    }
    echo "Senha válida.";
} else {
    echo "Senha inválida.";
}
?>