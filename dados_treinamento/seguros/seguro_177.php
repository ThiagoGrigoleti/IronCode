<?php

$birthdate = $_POST['birthdate'] ?? '';
$min_age = 18;
$birth = DateTime::createFromFormat('Y-m-d', $birthdate);
if ($birth && $birth->diff(new DateTime())->y >= $min_age) {
    echo "Idade válida: " . $birth->diff(new DateTime())->y . " anos.";
} else {
    echo "Idade mínima requerida: $min_age anos.";
}
?>