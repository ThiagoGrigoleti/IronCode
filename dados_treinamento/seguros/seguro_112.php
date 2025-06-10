<?php

$url = $_POST['website'] ?? '';

$url_sanitized = filter_var($url, FILTER_SANITIZE_URL);

$allowed_domains = ['example.com', 'sub.example.com'];
$parsed_url = parse_url($url_sanitized);
if ($parsed_url && filter_var($url_sanitized, FILTER_VALIDATE_URL) && isset($parsed_url['host']) && in_array($parsed_url['host'], $allowed_domains)) {
    echo "URL válida: " . htmlspecialchars($url_sanitized);
} else {
    echo "URL inválida ou domínio não permitido.";
}
?>