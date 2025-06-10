<?php

// 26. Prevenindo Path Traversal
$file = $_GET['file'];
$basePath = '/var/www/user_files/';
$realBasePath = realpath($basePath);
$userPath = $basePath . $file;
$realUserPath = realpath($userPath);

if ($realUserPath === false || strpos($realUserPath, $realBasePath) !== 0) {
    die("Acesso negado.");
}
// echo file_get_contents($realUserPath);
