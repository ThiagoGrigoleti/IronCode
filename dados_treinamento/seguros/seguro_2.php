<?php

// 2. Prevenção de SQL Injection com PDO (SELECT)
$stmt = $pdo->prepare('SELECT * FROM usuarios WHERE email = ?');
$stmt->execute([$_POST['email']]);
$user = $stmt->fetch();
