<?php

// 16. Sanitizando uma String de Entrada
$comment = filter_input(INPUT_POST, 'comment', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
