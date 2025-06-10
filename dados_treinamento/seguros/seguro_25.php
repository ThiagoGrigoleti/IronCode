<?php

// 25. Upload de Arquivos de Forma Segura
if (isset($_FILES['upload'])) {
    if ($_FILES['upload']['error'] !== UPLOAD_ERR_OK) {
        die("Erro no upload do arquivo.");
    }
    
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($_FILES['upload']['tmp_name']);
    $allowedMimeTypes = ['image/jpeg', 'image/png', 'application/pdf'];

    if (!in_array($mimeType, $allowedMimeTypes)) {
        die("Tipo de arquivo inválido.");
    }
    
    if ($_FILES['upload']['size'] > 2 * 1024 * 1024) { // 2MB
        die("Arquivo muito grande.");
    }

    $filename = uniqid() . '_' . basename($_FILES['upload']['name']);
    $uploadPath = '/var/www/uploads/' . $filename;

    if (!move_uploaded_file($_FILES['upload']['tmp_name'], $uploadPath)) {
        die("Falha ao mover o arquivo.");
    }
}
