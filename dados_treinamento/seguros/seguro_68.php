<?php

// 68. Lendo um arquivo CSV de forma segura
$handle = fopen("/path/to/data.csv", "r");
if ($handle !== FALSE) {
    while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
        // Sanitize cada $data[n] antes de usar
        $sanitized_data = array_map(function($value) {
            return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
        }, $data);
    }
    fclose($handle);
}
