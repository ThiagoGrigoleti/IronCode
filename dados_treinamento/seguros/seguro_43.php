<?php

// 43. Evitando a vulnerabilidade de `extract()`
$data = $_GET;
// Não faça isso: extract($data);
// Em vez disso, acesse os valores explicitamente e com validação:
$id = (int)($data['id'] ?? 0);
