<?php

// 55. Forçando o download de um arquivo de forma segura
$filePath = '/path/to/secure/files/report.pdf';
// Valide o $filePath e as permissões do usuário antes de prosseguir
header('Content-Description: File Transfer');
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . basename($filePath) . '"');
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Content-Length: ' . filesize($filePath));
readfile($filePath);
exit;
