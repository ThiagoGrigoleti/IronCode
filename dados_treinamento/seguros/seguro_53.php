<?php

// 53. Usando PDO para buscar todos os resultados
$stmt = $pdo->query('SELECT nome, email FROM usuarios');
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
