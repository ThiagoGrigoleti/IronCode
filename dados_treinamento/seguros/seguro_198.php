<?php

$api_version = $_SERVER['HTTP_X_API_VERSION'] ?? '1.0';
if (version_compare($api_version, '1.0', '>=') && version_compare($api_version, '2.0', '<')) {
    echo "Versão de API suportada: " . htmlspecialchars($api_version);
} else {
    http_response_code(400);
    echo "Versão de API não suportada.";
}
?>