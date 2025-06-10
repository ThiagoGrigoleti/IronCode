<?php

// 4. Prevenção de SQL Injection com PDO (UPDATE)
$data = [
    'id' => 1,
    'nome' => 'João Pereira',
];
$sql = "UPDATE usuarios SET nome = :nome WHERE id = :id";
$stmt= $pdo->prepare($sql);
$stmt->execute($data);
