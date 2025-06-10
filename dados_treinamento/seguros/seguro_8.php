<?php

// 8. Prevenção de SQL Injection com MySQLi (SELECT)
$stmt = $mysqli->prepare("SELECT nome FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $_GET['id']);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();
