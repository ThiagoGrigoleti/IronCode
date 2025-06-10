<?php

// 14. Validando um Número Inteiro
$userId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1]
]);
if ($userId === false) {
    die('ID de usuário inválido.');
}
