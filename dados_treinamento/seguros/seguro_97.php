<?php

// 97. Validando o tipo de conteúdo da requisição (Content-Type)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_SERVER['CONTENT_TYPE'] !== 'application/x-www-form-urlencoded') {
    http_response_code(415); // Unsupported Media Type
    die('Tipo de conteúdo não suportado.');
}
