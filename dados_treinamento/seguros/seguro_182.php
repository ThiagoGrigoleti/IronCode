<?php

require_once 'vendor/autoload.php';
use HTMLPurifier;
use HTMLPurifier_Config;
$config = HTMLPurifier_Config::createDefault();
$purifier = new HTMLPurifier($config);
$html_input = $_POST['html_input'] ?? '';
$clean_html = $purifier->purify($html_input);
echo "HTML sanitizado: " . htmlspecialchars($clean_html);
?>