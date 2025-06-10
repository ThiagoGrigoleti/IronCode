<?php

// 66. Validando um valor booleano
$sendEmail = filter_input(INPUT_POST, 'send_email', FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
if ($sendEmail === true) {
    // enviar email
}
