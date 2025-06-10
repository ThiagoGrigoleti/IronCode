<?php

$column = $_POST['sort_column'] ?? 'id';
$allowed_columns = ['id', 'name', 'created_at'];
$direction = $_POST['sort_direction'] ?? 'ASC';
$allowed_directions = ['ASC', 'DESC'];
if (in_array($column, $allowed_columns) && in_array($direction, $allowed_directions)) {
    $pdo = new PDO('mysql:host=localhost;dbname=app', 'user', getenv('DB_PASSWORD'));
    $stmt = $pdo->prepare("SELECT * FROM users ORDER BY $column $direction");
    $stmt->execute();
    echo "Consulta ordenada realizada.";
} else {
    echo "Parâmetros de ordenação inválidos.";
}
?>