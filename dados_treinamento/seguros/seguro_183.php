<?php

$max_size = 5 * 1024 * 1024;
if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
    if ($_FILES['file']['size'] <= $max_size) {
        echo "Tamanho de arquivo válido: " . $_FILES['file']['size'] . " bytes.";
    } else {
        echo "Arquivo excede o limite de " . $max_size . " bytes.";
    }
} else {
    echo "Erro no upload do arquivo.";
}
?>