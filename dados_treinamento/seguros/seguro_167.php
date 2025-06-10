<?php

$date = $_POST['date'] ?? '';
if (preg_match('/^(\d{2})\/(\d{2})\/(\d{4})$/', $date, $matches)) {
    if (checkdate($matches[2], $matches[1], $matches[3])) {
        echo "Data válida: " . htmlspecialchars($date);
    } else {
        echo "Data inválida.";
    }
} else {
    echo "Formato de data inválido.";
}
?>