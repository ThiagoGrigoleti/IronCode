<?php

require_once 'vendor/autoload.php';
use Endroid\QrCode\QrCode;
$text = $_POST['qr_text'] ?? '';
if ($text) {
    $qrCode = QrCode::create($text)
        ->setSize(300)
        ->setMargin(10);
    header('Content-Type: image/png');
    $qrCode->writeFile('php://output');
    exit;
} else {
    echo "Texto para QR code não fornecido.";
}
?>