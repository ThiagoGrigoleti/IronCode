<?php

// 50. Configurando um manipulador de exceção global
set_exception_handler(function($exception) {
    error_log("Exceção não capturada: " . $exception->getMessage());
    http_response_code(500);
    // echo "Ocorreu um erro inesperado.";
});
