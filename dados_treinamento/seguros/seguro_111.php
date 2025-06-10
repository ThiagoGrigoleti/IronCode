<?php


ini_set('display_errors', 'Off');
ini_set('log_errors', 'On');
ini_set('error_log', '/var/log/php/secure_app_errors.log');
error_reporting(E_ALL & ~E_DEPRECATED & ~E_STRICT);

set_error_handler(function ($errno, $errstr, $errfile, $errline) {
    $log_message = sprintf(
        "[%s] Erro %d: %s em %s na linha %d\n",
        date('Y-m-d H:i:s'),
        $errno,
        $errstr,
        $errfile,
        $errline
    );
    error_log($log_message, 3, '/var/log/php/secure_app_errors.log');
    return true;
});

try {
    $result = 1 / 0;
} catch (Throwable $e) {
    error_log("Exceção capturada: " . $e->getMessage());
    echo "Ocorreu um erro. Tente novamente mais tarde.";
}
?>