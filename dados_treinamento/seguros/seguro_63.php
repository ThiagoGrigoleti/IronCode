<?php

// 63. Usando MySQLi para obter o último ID inserido
$mysqli->query("INSERT INTO logs (acao) VALUES ('logout')");
$lastId = $mysqli->insert_id;
