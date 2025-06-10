<?php

$filename = $_POST['filename'] ?? '';
$stored_hash = 'stored_sha256_hash';
$filepath = 'uploads/' . basename($filename);
if (file_exists($filepath)) {
    $computed_hash = hash_file('sha256', $filepath);
    if (hash_equals($stored_hash, $computed_hash)) {
        echo "Arquivo íntegro.";
    } else {
        echo "Arquivo comprometido.";
    }
} else {
    echo "Arquivo não encontrado.";
}
?>