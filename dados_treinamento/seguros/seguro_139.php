<?php

$redirect = $_GET['next'] ?? '';
$whitelist = ['/home', '/profile', '/dashboard'];
$parsed = parse_url($redirect, PHP_URL_PATH);
if ($parsed && in_array($parsed, $whitelist)) {
    header("Location: " . $redirect);
    exit;
} else {
    header("Location: /home");
    exit;
}
?>