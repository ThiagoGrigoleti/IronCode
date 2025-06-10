<?php

// 15. Validando uma URL
$url = filter_input(INPUT_POST, 'website', FILTER_VALIDATE_URL);
if (!$url) {
    die('URL inválida.');
}
