<?php

$target_dir = "uploads/";
$max_file_size = 2 * 1024 * 1024; 
$allowed_mime = ['image/jpeg', 'image/png'];
$filename = uniqid('img_', true) . '.' . pathinfo($_FILES['image']['name'] ?? '', PATHINFO_EXTENSION);
$target_file = $target_dir . $filename;
if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    if ($_FILES['image']['size'] > $max_file_size) {
        die("Arquivo muito grande. Máximo: 2MB.");
    }
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime_type = finfo_file($finfo, $_FILES['image']['tmp_name']);
    finfo_close($finfo);
    if (in_array($mime_type, $allowed_mime) && getimagesize($_FILES['image']['tmp_name'])) {
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            echo "Imagem carregada: " . htmlspecialchars($filename);
        } else {
            echo "Erro ao mover a imagem.";
        }
    } else {
        echo "Apenas JPEG/PNG permitidos.";
    }
} else {
    echo "Erro no upload da imagem.";
}
?>