<?php

// 27. Executando Comandos de Sistema com Segurança
$userInput = 'arquivo; ls -la';
$argument = escapeshellarg($userInput);
$command = 'cat ' . $argument;
// system($command); // Cuidado extremo mesmo com escapeshellarg
