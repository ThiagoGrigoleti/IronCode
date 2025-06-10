<?php

// 38. Usando json_encode com flags de segurança
$data = ['<foo>', "'bar'", '"baz"', '&blong&', "\xc3\xa9"];
echo json_encode($data, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE);
