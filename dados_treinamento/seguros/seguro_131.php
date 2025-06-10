<?php

ini_set('display_errors', 'Off');
ini_set('log_errors', 'On');
ini_set('error_log', '/var/log/php/app_errors.log');
error_reporting(E_ALL & ~E_NOTICE);
set_error_handler(function ($errno, $errstr, $errfile, $errline) {
    $log_message = sprintf(
        "[%s] Erro %d: %s em %s:%d\n",
        date('Y-m-d H:i:s'),
        $errno,
        $errstr,
        $errfile,
        $errline
    );
    error_log($log_message, 3, '/var/log/php/app_errors.log');
    http_response_code(500);
    echo "Erro interno. Tente novamente mais tarde.";
    return true;
});
try {
    trigger_error("Teste de erro personalizado", E_USER_ERROR);
} catch (Throwable $e) {
    error_log("Exceção: " . $e->getMessage());
}
?>