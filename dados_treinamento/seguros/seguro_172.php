<?php

$url = $_POST['url'] ?? '';
if (filter_var($url, FILTER_VALIDATE_URL)) {
    echo "URL válida: " . htmlspecialchars($url);
} else {
    echo "URL inválida.";
}
?>