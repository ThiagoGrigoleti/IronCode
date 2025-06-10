<?php

// 13. Validando um Endereço de E-mail
$email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
if (!$email) {
    die('Endereço de e-mail inválido.');
}
