<?php

// 62. Usando PDO para obter o último ID inserido
$pdo->prepare("INSERT INTO logs (acao) VALUES (?)")->execute(['login']);
$lastId = $pdo->lastInsertId();
