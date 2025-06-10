<?php

// 79. Validando o host HTTP
$allowed_hosts = ['meusite.com', 'www.meusite.com'];
if (!in_array($_SERVER['HTTP_HOST'], $allowed_hosts)) {
    header('HTTP/1.1 400 Bad Request');
    exit;
}
