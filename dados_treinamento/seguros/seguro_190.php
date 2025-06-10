<?php

$json_file = $_FILES['json_file']['tmp_name'] ?? '';
if (is_uploaded_file($json_file)) {
    $content = file_get_contents($json_file);
    if (json_decode($content) && json_last_error() === JSON_ERROR_NONE) {
        echo "Arquivo JSON válido.";
    } else {
        echo "Arquivo JSON inválido.";
    }
} else {
    echo "Nenhum arquivo JSON enviado.";
}
?>