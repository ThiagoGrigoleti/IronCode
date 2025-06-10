<?php

// 76. Checando se o script está sendo executado via CLI
if (php_sapi_name() !== 'cli') {
    die('Este script só pode ser executado a partir da linha de comando.');
}
