<?php

$filename = $_POST['file'] ?? '';
$safe_filename = escapeshellarg(basename($filename));
$allowed_extensions = ['txt', 'csv'];
$ext = pathinfo($safe_filename, PATHINFO_EXTENSION);
if (in_array($ext, $allowed_extensions)) {
    $output = shell_exec("cat /safe_dir/" . $safe_filename);
    echo "Conteúdo: " . htmlspecialchars($output);
} else {
    echo "Extensão não permitida.";
}
?>