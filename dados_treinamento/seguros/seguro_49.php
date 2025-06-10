<?php

// 49. Usando try-catch para lidar com exceções de forma graciosa
try {
    // Código que pode lançar uma exceção
    $user = findUserById(123);
} catch (UserNotFoundException $e) {
    http_response_code(404);
    echo json_encode(['error' => 'Usuário não encontrado']);
    exit;
}
