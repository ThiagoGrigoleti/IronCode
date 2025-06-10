<?php

// 30. Desabilitando a Exibição de Erros em Produção
ini_set('display_errors', '0');
ini_set('log_errors', '1');
ini_set('error_log', '/var/log/php-errors.log');
error_reporting(E_ALL);
