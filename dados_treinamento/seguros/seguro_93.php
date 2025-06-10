<?php

// 93. Verificando o tamanho da entrada antes de processar
$max_length = 1024;
if (strlen($_POST['comment']) > $max_length) {
    die("Comentário muito longo.");
}
