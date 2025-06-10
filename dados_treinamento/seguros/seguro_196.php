<?php

$target_dir = "uploads/";
$max_size = 5 * 1024 * 1024;
$filename = uniqid('pdf_', true) . '.pdf';
$target_file = $target_dir . $filename;
if (isset($_FILES['pdf']) && $_FILES['pdf']['error'] === UPLOAD_ERR_OK) {
    if ($_FILES['pdf']['size'] > $max_size) {
        die("PDF muito grande. Máximo: 5MB.");
    }
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $_FILES['pdf']['tmp_name']);
    finfo_close($finfo);
    if ($mime === 'application/pdf') {
        if (move_uploaded_file($_FILES['pdf']['tmp_name'], $target_file)) {
            echo "PDF carregado: " . htmlspecialchars($filename);
        } else {
            echo "Erro ao mover o arquivo.";
        }
    } else {
        echo "Apenas PDF permitido.";
    }
} else {
    echo "Erro no upload.";
}
?>