<?php

// 74. Usando prepared statements com LIKE
$searchTerm = "%" . $_POST['search'] . "%";
$stmt = $pdo->prepare("SELECT * FROM produtos WHERE nome LIKE ?");
$stmt->execute([$searchTerm]);
$results = $stmt->fetchAll();
