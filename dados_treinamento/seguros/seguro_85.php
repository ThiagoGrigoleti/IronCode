<?php

// 85. Usando senhas diferentes para ambientes diferentes
// Em seu arquivo de configuração:
$environment = getenv('APP_ENV'); // ex: 'development', 'production'
if ($environment === 'production') {
    $db_password = getenv('DB_PROD_PASS');
} else {
    $db_password = 'dev_password';
}
