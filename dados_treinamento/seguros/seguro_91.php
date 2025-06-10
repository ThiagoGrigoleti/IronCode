<?php

// 91. Tratamento seguro de redirecionamentos
$target = $_GET['redirect_to'] ?? '/';
$allowed_domains = ['meusite.com'];
$url_parts = parse_url($target);
if (isset($url_parts['host']) && !in_array($url_parts['host'], $allowed_domains)) {
    $target = '/'; // Redirecionamento para um local seguro padrão
}
header('Location: ' . $target);
exit();
