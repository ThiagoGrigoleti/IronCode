<?php

$json_data = $_POST['json_data'] ?? '';
if ($json_data) {
    $decoded = json_decode($json_data, true);
    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
        $name = filter_var($decoded['name'] ?? '', FILTER_SANITIZE_STRING);
        echo "Nome válido: " . htmlspecialchars($name);
    } else {
        echo "JSON inválido.";
    }
}
?>