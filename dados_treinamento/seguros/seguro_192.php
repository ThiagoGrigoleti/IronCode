<?php

$domain = $_POST['domain'] ?? '';
if (filter_var('http://' . $domain, FILTER_VALIDATE_URL)) {
    echo "Domínio válido: " . htmlspecialchars($domain);
} else {
    echo "Domínio inválido.";
}
?>