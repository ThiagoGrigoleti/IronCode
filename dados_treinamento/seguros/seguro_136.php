<?php

$datetime = $_POST['event_datetime'] ?? '';
$datetime_obj = DateTime::createFromFormat('Y-m-d H:i:s', $datetime);
if ($datetime_obj && $datetime_obj->format('Y-m-d H:i:s') === $datetime) {
    $now = new DateTime();
    if ($datetime_obj >= $now) {
        echo "Data e hora válidas: " . htmlspecialchars($datetime);
    } else {
        echo "A data e hora devem ser no futuro.";
    }
} else {
    echo "Formato inválido (use AAAA-MM-DD HH:MM:SS).";
}
?>