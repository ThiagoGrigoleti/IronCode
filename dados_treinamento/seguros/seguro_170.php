<?php

$input = $_POST['input'] ?? '';
if (strlen($input) <= 255) {
    echo "Entrada válida: " . htmlspecialchars($input);
} else {
    echo "Entrada excede 255 caracteres.";
}
?>