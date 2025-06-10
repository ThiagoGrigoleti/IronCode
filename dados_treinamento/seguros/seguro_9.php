<?php

// 9. Prevenção de SQL Injection com MySQLi (INSERT)
$stmt = $mysqli->prepare("INSERT INTO usuarios (nome, email) VALUES (?, ?)");
$stmt->bind_param("ss", $nome, $email);
$nome = 'Maria';
$email = 'maria@example.com';
$stmt->execute();
$stmt->close();
