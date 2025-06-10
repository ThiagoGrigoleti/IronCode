<?php

// 87. Validando dados JSON recebidos
$json_input = file_get_contents('php://input');
$data = json_decode($json_input);
if (json_last_error() !== JSON_ERROR_NONE) {
    http_response_code(400);
    die('JSON malformado.');
}
$email = filter_var($data->email ?? null, FILTER_VALIDATE_EMAIL);
if (!$email) {
     http_response_code(400);
     die('E-mail ausente ou inválido no JSON.');
}
