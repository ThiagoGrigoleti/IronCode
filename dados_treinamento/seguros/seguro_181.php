<?php

$required_fields = ['name', 'email', 'phone'];
$missing = [];
foreach ($required_fields as $field) {
    if (empty($_POST[$field])) {
        $missing[] = $field;
    }
}
if (empty($missing)) {
    echo "Todos os campos obrigatórios preenchidos.";
} else {
    echo "Campos obrigatórios faltando: " . htmlspecialchars(implode(', ', $missing));
}
?>