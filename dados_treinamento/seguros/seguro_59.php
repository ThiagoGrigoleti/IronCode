<?php

// 59. Usando prepared statements com a cláusula IN
$ids = [1, 5, 8];
$placeholders = implode(',', array_fill(0, count($ids), '?'));
$stmt = $pdo->prepare("SELECT * FROM produtos WHERE id IN ($placeholders)");
$stmt->execute($ids);
$products = $stmt->fetchAll();
