<?php

$start_date = $_POST['start_date'] ?? '';
$end_date = $_POST['end_date'] ?? '';
$start = DateTime::createFromFormat('Y-m-d', $start_date);
$end = DateTime::createFromFormat('Y-m-d', $end_date);
if ($start && $end && $start <= $end) {
    echo "Intervalo de datas válido.";
} else {
    echo "Intervalo de datas inválido.";
}
?>