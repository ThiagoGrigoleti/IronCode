<?php

// 44. Sanitizando um array de inteiros
$ids = filter_input(INPUT_POST, 'ids', FILTER_VALIDATE_INT, FILTER_REQUIRE_ARRAY);
if ($ids) {
    // $ids agora é um array de inteiros ou null/false se a validação falhar
}
