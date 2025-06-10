<?php

// 51. Limpando o nome de um arquivo para armazenamento seguro
$originalFilename = "My File's Name (2024).jpg";
$safeFilename = preg_replace("/[^a-zA-Z0-9\._-]/", "", basename($originalFilename));
$extension = pathinfo($originalFilename, PATHINFO_EXTENSION);
$finalFilename = uniqid() . '_' . $safeFilename . '.' . $extension;
