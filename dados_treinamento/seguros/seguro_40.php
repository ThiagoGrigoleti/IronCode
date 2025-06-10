<?php

// 40. Escrevendo em um arquivo com file_put_contents de forma segura
// (Novamente, valide o caminho do arquivo)
file_put_contents('/path/to/safe/file.log', 'Log entry' . PHP_EOL, FILE_APPEND | LOCK_EX);
