<?php

$pdo = new PDO('mysql:host=localhost;dbname=app', 'user', getenv('DB_PASSWORD'));
$stmt = $pdo->query("SELECT name, email FROM users");
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="users.csv"');
$fp = fopen('php://output', 'w');
fputcsv($fp, ['Name', 'Email']);
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    fputcsv($fp, [htmlspecialchars($row['name']), htmlspecialchars($row['email'])]);
}
fclose($fp);
exit;
?>