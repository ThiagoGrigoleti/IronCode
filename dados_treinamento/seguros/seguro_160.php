<?php

$lat = $_POST['latitude'] ?? '';
$lng = $_POST['longitude'] ?? '';
if (filter_var($lat, FILTER_VALIDATE_FLOAT) && filter_var($lng, FILTER_VALIDATE_FLOAT) &&
    $lat >= -90 && $lat <= 90 && $lng >= -180 && $lng <= 180) {
    echo "Coordenadas válidas: " . htmlspecialchars("$lat, $lng");
} else {
    echo "Coordenadas inválidas.";
}
?>