<?php

$redirect_url = $_GET['redirect'] ?? '';
$allowed_domains = ['example.com', 'sub.example.com'];
$parsed_url = parse_url($redirect_url);
if ($parsed_url && isset($parsed_url['host']) && in_array($parsed_url['host'], $allowed_domains) && filter_var($redirect_url, FILTER_VALIDATE_URL)) {
    header("Location: " . $redirect_url);
    exit;
} else {
    header("Location: /safe_default_page.php");
    exit;
}
?>