<?php

// 3. Prevenção de SQL Injection com PDO (INSERT)
$data = [
    'nome' => 'João Silva',
    'email' => 'joao.silva@example.com',
    'senha' => password_hash('senha123', PASSWORD_DEFAULT),
];
$sql = "INSERT INTO usuarios (nome, email, senha) VALUES (:nome, :email, :senha)";
$stmt= $pdo->prepare($sql);
$stmt->execute($data);
