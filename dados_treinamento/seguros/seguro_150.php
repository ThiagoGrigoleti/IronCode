<?php

$ip = $_POST['ip'] ?? '';
if (filter_var($ip, FILTER_VALIDATE_IP)) {
    echo "IP válido: " . htmlspecialchars($ip);
} else {
    echo "IP inválido.";
}
?>