<?php

$target_dir = "uploads/";
$max_size = 10 * 1024 * 1024;
$filename = uniqid('audio_', true) . '.mp3';
$target_file = $target_dir . $filename;
if (isset($_FILES['audio']) && $_FILES['audio']['error'] === UPLOAD_ERR_OK) {
    if ($_FILES['audio']['size'] > $max_size) {
        die("Arquivo muito grande. Máximo: 10MB.");
    }
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $_FILES['audio']['tmp_name']);
    finfo_close($finfo);
    if ($mime === 'audio/mpeg') {
        if (move_uploaded_file($_FILES['audio']['tmp_name'], $target_file)) {
            echo "Áudio carregado: " . htmlspecialchars($filename);
        } else {
            echo "Erro ao mover o arquivo.";
        }
    } else {
        echo "Apenas MP3 permitido.";
    }
} else {
    echo "Erro no upload.";
}
?>