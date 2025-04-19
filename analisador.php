<?php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => true, 'message' => 'Método não permitido. Use POST.']);
    exit;
}

if (!isset($_FILES['file'])) {
    http_response_code(400);
    echo json_encode(['error' => true, 'message' => 'Nenhum arquivo enviado.']);
    exit;
}

$file = $_FILES['file'];
$extensao = pathinfo($file['name'], PATHINFO_EXTENSION);

if (strtolower($extensao) !== 'php') {
    http_response_code(400);
    echo json_encode(['error' => true, 'message' => 'O arquivo enviado não é um PHP.']);
    exit;
}

$conteudo = file_get_contents($file['tmp_name']);
$temFuncoes = preg_match_all('/function\s+\w+\s*\(/', $conteudo, $matches);

$resposta = [
    'file' => $file['name'],
    'containsFuncions' => $temFuncoes > 0,
    'foundFunctions' => $matches ?? []
];
http_response_code(200);
header('Content-Type: application/json');
echo json_encode($resposta);
