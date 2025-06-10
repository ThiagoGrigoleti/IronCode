<?php

$quantity = $_POST['quantity'] ?? '';
if (filter_var($quantity, FILTER_VALIDATE_INT) && $quantity > 0) {
    echo "Quantidade válida: " . htmlspecialchars($quantity);
} else {
    echo "Quantidade inválida. Deve ser um número inteiro positivo.";
}
?>