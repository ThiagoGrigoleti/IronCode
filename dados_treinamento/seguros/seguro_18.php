<?php

// 18. Verificando um Hash de Senha
$submittedPassword = $_POST['senha'];
if (password_verify($submittedPassword, $hash)) {
    // Senha correta
} else {
    // Senha incorreta
}
