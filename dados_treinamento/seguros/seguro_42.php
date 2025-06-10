<?php

// 42. Usando um Autoloader para evitar includes manuais inseguros
spl_autoload_register(function ($className) {
    // Substitua por sua lógica de mapeamento de classes
    $file = __DIR__ . '/src/' . str_replace('\\', '/', $className) . '.php';
    if (file_exists($file)) {
        require $file;
    }
});
