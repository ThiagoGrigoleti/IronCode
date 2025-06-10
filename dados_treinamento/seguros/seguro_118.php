<?php

$input_data = $_POST['form_data'] ?? [];
$filters = [
    'name' => FILTER_SANITIZE_STRING,
    'email' => FILTER_SANITIZE_EMAIL,
    'age' => [
        'filter' => FILTER_SANITIZE_NUMBER_INT,
        'options' => ['min_range' => 18, 'max_range' => 120]
    ]
];
$sanitized_data = filter_var_array($input_data, $filters);

if (isset($sanitized_data['email']) && !filter_var($sanitized_data['email'], FILTER_VALIDATE_EMAIL)) {
    $sanitized_data['email'] = null;
}
echo "Dados sanitizados: <pre>" . htmlspecialchars(print_r($sanitized_data, true)) . "</pre>";
?>