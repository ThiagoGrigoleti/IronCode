<?php

// 11. Prevenção de SQL Injection com MySQLi (DELETE)
$stmt = $mysqli->prepare("DELETE FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $id);
$id = 3;
$stmt->execute();
$stmt->close();
