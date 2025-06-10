<?php

$input = $_POST['filename'] ?? '';
$safe_input = escapeshellarg(basename($input));
$allowed_extensions = ['txt', 'log'];
$file_ext = pathinfo($safe_input, PATHINFO_EXTENSION);
if (in_array($file_ext, $allowed_extensions)) {
    $output = shell_exec("cat /safe_directory/" . $safe_input);
    echo htmlspecialchars($output);
} else {
    echo "Extensão de arquivo não permitida.";
}
?>