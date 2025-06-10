<?php

// 54. Usando PDO para buscar um valor de uma única coluna
$stmt = $pdo->prepare('SELECT COUNT(*) FROM usuarios WHERE ativo = ?');
$stmt->execute([1]);
$activeUsersCount = $stmt->fetchColumn();
