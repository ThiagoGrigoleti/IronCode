<?php

$target_dir = "uploads/";
$max_file_size = 10 * 1024 * 1024;
$allowed_mime = ['application/pdf'];
$filename = uniqid('pdf_', true) . '.pdf';
$target_file = $target_dir . $filename;

if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {

    if ($_FILES['file']['size'] > $max_file_size) {
        die("Arquivo muito grande. Máximo permitido: 10MB.");
    }

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime_type = finfo_file($finfo, $_FILES['file']['tmp_name']);
    finfo_close($finfo);
    if (in_array($mime_type, $allowed_mime)) {
        if (move_uploaded_file($_FILES['file']['tmp_name'], $target_file)) {
            echo "Arquivo PDF carregado com sucesso: " . htmlspecialchars($filename);
        } else {
            echo "Erro ao mover o arquivo.";
        }
    } else {
        echo "Apenas arquivos PDF são permitidos.";
    }
} else {
    echo "Nenhum arquivo enviado ou erro no upload.";
}
?>