<?php

// 60. Sanitizando output para atributos HTML
$linkText = 'Clique aqui';
$url = 'javascript:alert(1)'; // URL maliciosa
$safeUrl = htmlspecialchars($url, ENT_QUOTES, 'UTF-8');
// echo '<a href="' . $safeUrl . '">' . htmlspecialchars($linkText) . '</a>';
