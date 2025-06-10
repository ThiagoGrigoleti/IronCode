<?php

// 52. Validando um endereço IP
$ip = filter_input(INPUT_SERVER, 'REMOTE_ADDR', FILTER_VALIDATE_IP);
if (!$ip) {
    die('IP inválido.');
}
