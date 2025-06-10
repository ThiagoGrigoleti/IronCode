<?php

// 82. Limpando a saída do buffer para evitar vazamento de dados
ob_start();
// ... código que pode falhar
$success = false;
if ($success) {
    ob_end_flush(); // Envia a saída
} else {
    ob_end_clean(); // Descarta a saída
}
