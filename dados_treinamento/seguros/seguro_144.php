<?php

$target_dir = "uploads/";
$max_size = 5 * 1024 * 1024;
$filename = uniqid('csv_', true) . '.csv';
$target_file = $target_dir . $filename;
if (isset($_FILES['csv_file']) && $_FILES['csv_file']['error'] === UPLOAD_ERR_OK) {
    if ($_FILES['csv_file']['size'] > $max_size) {
        die("Arquivo muito grande. Máximo: 5MB.");
    }
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $_FILES['csv_file']['tmp_name']);
    finfo_close($finfo);
    if ($mime === 'text/csv' || $mime === 'text/plain') {
        if (move_uploaded_file($_FILES['csv_file']['tmp_name'], $target_file)) {
            echo "CSV carregado: " . htmlspecialchars($filename);
        } else {
            echo "Erro ao mover o arquivo.";
        }
    } else {
        echo "Apenas arquivos CSV são permitidos.";
    }
} else {
    echo "Erro no upload.";
}
?>