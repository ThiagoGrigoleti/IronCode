<?php

session_start();
$request_key = $_POST['request_key'] ?? '';
$cache_key = 'request_' . hash('sha256', $request_key);
if (apcu_fetch($cache_key)) {
    die("Requisição duplicada detectada.");
}
apcu_store($cache_key, true, 60);
echo "Requisição processada.";
?>