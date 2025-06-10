<?php

// 92. Usando PDO::PARAM_INT para forçar o tipo de dado
$userId = "1; DELETE FROM usuarios";
$stmt = $pdo->prepare('SELECT * FROM usuarios WHERE id = :id');
$stmt->bindValue(':id', $userId, PDO::PARAM_INT);
$stmt->execute(); // A execução falhará ou tratará a entrada como o inteiro 1
