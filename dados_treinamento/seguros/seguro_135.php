<?php

session_start();
$file_id = filter_var($_GET['file_id'] ?? 0, FILTER_VALIDATE_INT);
if ($file_id === false) {
    die("ID de arquivo inválido.");
}
$pdo = new PDO('mysql:host=localhost;dbname=files', 'user', getenv('DB_PASSWORD'));
$stmt = $pdo->prepare("SELECT filename, user_id FROM uploads WHERE id = ?");
$stmt->execute([$file_id]);
$file = $stmt->fetch();
if ($file && $file['user_id'] == ($_SESSION['user_id'] ?? 0)) {
    $filepath = 'Uploads/' . basename($file['filename']);
    if (file_exists($filepath)) {
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . basename($file['filename']) . '"');
        readfile($filepath);
        exit;
    }
}
http_response_code(403);
echo "Arquivo não encontrado ou acesso negado.";
?>