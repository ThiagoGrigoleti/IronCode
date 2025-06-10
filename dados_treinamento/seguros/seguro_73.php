<?php

// 73. Evitando a supressão de erros com @
// Não faça: $file = @fopen('nonexistent.txt', 'r');
// Faça:
if (file_exists('existent.txt')) {
    $file = fopen('existent.txt', 'r');
}
