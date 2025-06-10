<?php

$pdo = new PDO('mysql:host=localhost;dbname=shop', 'user', getenv('DB_PASSWORD'), [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$category = $_POST['category'] ?? '';
$min_price = filter_var($_POST['min_price'] ?? 0, FILTER_VALIDATE_FLOAT);
$stmt = $pdo->prepare("SELECT name, price FROM products WHERE category = :category AND price >= :min_price");
$stmt->bindParam(':category', $category, PDO::PARAM_STR);
$stmt->bindParam(':min_price', $min_price, PDO::PARAM_STR);
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach ($products as $product) {
    echo "Produto: " . htmlspecialchars($product['name']) . " - Preço: " . htmlspecialchars($product['price']) . "<br>";
}
?>