<?php

// 10. Prevenção de SQL Injection com MySQLi (UPDATE)
$stmt = $mysqli->prepare("UPDATE usuarios SET nome = ? WHERE id = ?");
$stmt->bind_param("si", $novo_nome, $id);
$novo_nome = 'Maria Souza';
$id = 2;
$stmt->execute();
$stmt->close();
