<?php

session_start();
$file_id = $_GET['file_id'] ?? 0;
if (!is_numeric($file_id)) {
    die("ID de arquivo inválido.");
}
$pdo = new PDO('mysql:host=localhost;dbname=test', 'user', getenv('DB_PASSWORD'));
$stmt = $pdo->prepare("SELECT filename, user_id FROM files WHERE id = ?");
$stmt->execute([$file_id]);
$file = $stmt->fetch();
if ($file && $file['user_id'] == $_SESSION['user_id']) {
    $filepath = 'uploads/' . basename($file['filename']);
    if (file_exists($filepath)) {
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . basename($file['filename']) . '"');
        readfile($filepath);
        exit;
    } else {
        echo "Arquivo não encontrado.";
    }
} else {
    http_response_code(403);
    echo "Acesso negado.";
}
?>