<?php

$price = $_GET['price'];
$query = "SELECT * FROM products WHERE price < $price";
$result = mysqli_query($conn, $query);

?>

<?php

$error = $_GET['error'];
echo "Erro: $error";

?>

<?php

$input = $_GET['input'];
exec("grep $input log.txt");

?>

<?php

$term = $_GET['term'];
$query = "SELECT * FROM articles WHERE title LIKE '$term%'";
$result = mysqli_query($conn, $query);

?>

<?php

$comment = $_POST['comment'];
mysqli_query($conn, "INSERT INTO forum_posts (content) VALUES ('$comment')");

?>

<?php

$page = $_GET['page'];
include($page . '.php');

?>

<?php

$username = $_POST['username'];
$password = $_POST['password'];
$query = "SELECT * FROM users WHERE username = '$username' OR password = '$password'";
$result = mysqli_query($conn, $query);

?>