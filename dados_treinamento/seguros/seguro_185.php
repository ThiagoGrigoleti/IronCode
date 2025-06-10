<?php

$password = $_POST['password'] ?? '';
if (strlen($password) >= 8 && preg_match('/[A-Z]/', $password) && preg_match('/[0-9]/', $password) && preg_match('/[^A-Za-z0-9]/', $password)) {
    echo "Senha forte.";
} else {
    echo "Senha fraca. Deve ter pelo menos 8 caracteres, uma maiúscula, um número e um caractere especial.";
}
?>