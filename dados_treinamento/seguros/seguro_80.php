<?php

// 80. Usando filter_var para sanitização
$string = "<h1>Olá Mundo!</h1>";
$sanitizedString = filter_var($string, FILTER_SANITIZE_STRING); // Obsoleto no PHP 8
$sanitizedStringNew = htmlspecialchars($string); // Alternativa moderna
