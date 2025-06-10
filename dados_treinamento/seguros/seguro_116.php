<?php

$date_str = $_POST['event_date'] ?? '';
$date_obj = DateTime::createFromFormat('Y-m-d', $date_str);
if ($date_obj && $date_obj->format('Y-m-d') === $date_str) {

    $now = new DateTime();
    if ($date_obj > $now) {
        echo "Data válida e no futuro: " . htmlspecialchars($date_str);
    } else {
        echo "A data deve ser no futuro.";
    }
} else {
    echo "Formato de data inválido (use AAAA-MM-DD).";
}
?>