<?php

// 5. Prevenção de SQL Injection com PDO (DELETE)
$id = 1;
$stmt = $pdo->prepare("DELETE FROM usuarios WHERE id = ?");
$stmt->execute([$id]);
