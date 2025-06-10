<?php

// 19. Atualizando um Hash de Senha se Necessário
if (password_verify($submittedPassword, $hash)) {
    if (password_needs_rehash($hash, PASSWORD_ARGON2ID)) {
        $newHash = password_hash($submittedPassword, PASSWORD_ARGON2ID);
        // Salvar $newHash no banco de dados
    }
}
