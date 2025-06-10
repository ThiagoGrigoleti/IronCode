<?php

$target_dir = "uploads/";
$max_size = 2 * 1024 * 1024;
$filename = uniqid('image_', true) . '.jpg';
$target_file = $target_dir . $filename;
if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    if ($_FILES['image']['size'] > $max_size) {
        die("Imagem muito grande. Máximo: 2MB.");
    }
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $_FILES['image']['tmp_name']);
    finfo_close($finfo);
    if (in_array($mime, ['image/jpeg', 'image/png'])) {
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            echo "Imagem carregada: " . htmlspecialchars($filename);
        } else {
            echo "Erro ao mover a imagem.";
        }
    } else {
        echo "Apenas JPG ou PNG permitido.";
    }
} else {
    echo "Erro no upload.";
}
?>