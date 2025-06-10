<?php

// 77. Usando um valor de retorno para `include`
// config.php: return ['db_host' => 'localhost'];
$config = include 'config.php';
if ($config === false) {
    die('Não foi possível carregar a configuração.');
}
