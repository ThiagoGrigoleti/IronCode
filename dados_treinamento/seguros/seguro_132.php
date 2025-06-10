<?php

$url = $_POST['url'] ?? '';
$url_sanitized = filter_var($url, FILTER_SANITIZE_URL);
$allowed_protocols = ['https'];
$parsed_url = parse_url($url_sanitized);
if ($parsed_url && in_array($parsed_url['scheme'] ?? '', $allowed_protocols) && filter_var($url_sanitized, FILTER_VALIDATE_URL)) {
    echo "URL válida: " . htmlspecialchars($url_sanitized);
} else {
    echo "URL inválida ou protocolo não permitido (apenas HTTPS).";
}
?>