<?php

$active = $_POST['active'] ?? '';
if (in_array($active, ['true', 'false', '1', '0'], true)) {
    echo "Valor booleano válido: " . htmlspecialchars($active);
} else {
    echo "Valor booleano inválido.";
}
?>