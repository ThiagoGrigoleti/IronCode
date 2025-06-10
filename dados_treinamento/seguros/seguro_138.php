<?php

$input = $_POST['data'] ?? [];
$filters = [
    'username' => FILTER_SANITIZE_STRING,
    'email' => FILTER_SANITIZE_EMAIL,
    'age' => [
        'filter' => FILTER_VALIDATE_INT,
        'options' => ['min_range' => 13, 'max_range' => 100]
    ],
    'score' => FILTER_VALIDATE_FLOAT
];
$sanitized = filter_var_array($input, $filters);
if (isset($sanitized['email']) && !filter_var($sanitized['email'], FILTER_VALIDATE_EMAIL)) {
    $sanitized['email'] = null;
}
echo "Dados sanitizados: <pre>" . htmlspecialchars(print_r($sanitized, true)) . "</pre>";
?>