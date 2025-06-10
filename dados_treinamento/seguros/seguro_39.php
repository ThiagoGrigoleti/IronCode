<?php

// 39. Lendo um arquivo com file_get_contents de forma segura
// (A segurança depende da validação do caminho do arquivo, veja o exemplo #26)
$content = file_get_contents('/path/to/safe/file.txt');
