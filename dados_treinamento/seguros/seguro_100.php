<?php

// 100. Construindo consultas dinâmicas de forma segura
$allowed_columns = ['nome', 'data_cadastro'];
$sort_column = $_GET['sort'] ?? 'nome';
if (!in_array($sort_column, $allowed_columns)) {
    $sort_column = 'nome'; // Valor padrão seguro
}
$sql = "SELECT * FROM produtos ORDER BY " . $sort_column; // Seguro porque o valor foi validado
$stmt = $pdo->query($sql);
$results = $stmt->fetchAll();

?>
