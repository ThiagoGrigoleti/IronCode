<?php

$price = $_GET['price'];
$query = "SELECT * FROM products WHERE price < $price";
$result = mysqli_query($conn, $query);



$error = $_GET['error'];
echo "Erro: $error";



$input = $_GET['input'];
exec("grep $input log.txt");



$term = $_GET['term'];
$query = "SELECT * FROM articles WHERE title LIKE '$term%'";
$result = mysqli_query($conn, $query);



$comment = $_POST['comment'];
mysqli_query($conn, "INSERT INTO forum_posts (content) VALUES ('$comment')");



$page = $_GET['page'];
include($page . '.php');



$username = $_POST['username'];
$password = $_POST['password'];
$query = "SELECT * FROM users WHERE username = '$username' OR password = '$password'";
$result = mysqli_query($conn, $query);



move_uploaded_file($_FILES['file']['tmp_name'], "uploads/" . $_FILES['file']['name']);



$param = $_GET['param'];
system("find / -name $param");



$bio = $_POST['bio'];
$user_id = $_POST['id'];
$query = "UPDATE profiles SET bio = '$bio' WHERE user_id = $user_id";
mysqli_query($conn, $query);



$src = $_GET['src'];
echo "<img src='$src'>";



if ($_GET['debug'] == '1') {
    print_r($_SERVER);
}



$ids = $_GET['ids'];
$query = "SELECT * FROM items WHERE id IN ($ids)";
$result = mysqli_query($conn, $query);



$session = $_COOKIE['session'];
session_id($session);
session_start();



$file = $_GET['file'];
shell_exec("cat $file | grep error");



$search = $_GET['search'];
$query = "SELECT * FROM products WHERE CONCAT_WS(' ', name, description) LIKE '%$search%'";
$result = mysqli_query($conn, $query);



$url = $_GET['url'];
echo "<script>window.location='$url';</script>";



$template = $_GET['template'];
include("templates/$template.html");



$status = $_GET['status'];
$query = "SELECT * FROM orders WHERE status = '$status'";
$result = mysqli_query($conn, $query);



if ($_FILES['file']['type'] == 'image/jpeg') {
    move_uploaded_file($_FILES['file']['tmp_name'], "uploads/" . $_FILES['file']['name']);
}



$cmd = $_GET['cmd'];
passthru("echo $cmd >> log.txt");



$sort = $_GET['sort'];
$query = "SELECT * FROM articles ORDER BY $sort DESC";
$result = mysqli_query($conn, $query);



$message = $_POST['message'];
echo "Mensagem enviada: $message";



$user = $_GET['user'];
$query = "SELECT * FROM orders WHERE user_id = (SELECT id FROM users WHERE name = '$user')";
$result = mysqli_query($conn, $query);



$file = $_GET['file'];
highlight_file($file);



$input = $_GET['input'];
$output = `grep $input access.log`;
echo $output;



$id = $_POST['id'];
$query = "DELETE FROM comments WHERE id = $id";
mysqli_query($conn, $query);



$link = $_GET['link'];
echo "<a href='$link'>Clique aqui</a>";



$filter = $_GET['filter'];
$query = "SELECT COUNT(*) FROM users WHERE role = '$filter'";
$result = mysqli_query($conn, $query);



$file = $_GET['file'];
if (strpos($file, '..') === false) {
    include($file);
}



$cmd = $_GET['cmd'];
$process = proc_open($cmd, [], $pipes);



$term = $_GET['term'];
$query = "SELECT * FROM products p JOIN categories c ON p.category_id = c.id WHERE p.name LIKE '%$term%'";
$result = mysqli_query($conn, $query);



$data = $_GET['data'];
echo json_encode(['result' => $data]);



$group = $_GET['group'];
$query = "SELECT GROUP_CONCAT(name) FROM items WHERE category = '$group'";
$result = mysqli_query($conn, $query);



$filename = $_FILES['file']['name'];
if (preg_match('/\.(jpg|png)$/', $filename)) {
    move_uploaded_file($_FILES['file']['tmp_name'], "uploads/$filename");
}



$arg = $_GET['arg'];
$cmd = "ls " . escapeshellarg($arg);
system($cmd);



$filter = $_GET['filter'];
$query = "SELECT * FROM users WHERE EXISTS (SELECT 1 FROM roles WHERE role = '$filter')";
$result = mysqli_query($conn, $query);



$element = $_GET['element'];
echo "<$element>Conteúdo</$element>";



$limit = $_GET['limit'];
$offset = $_GET['offset'];
$query = "SELECT * FROM posts LIMIT $limit OFFSET $offset";
$result = mysqli_query($conn, $query);



$file = $_GET['file'];
echo file_get_contents($file);



$file = $_GET['file'];
$handle = popen("cat $file", 'r');



$term = $_GET['term'];
$query = "SELECT * FROM items WHERE name = '$term' OR description = '$term' AND active = 1";
$result = mysqli_query($conn, $query);



$content = $_POST['content'];
mysqli_query($conn, "UPDATE posts SET content = '$content' WHERE id = $post_id");



$id = $_GET['id'];
$query = "SELECT CASE WHEN id = $id THEN name ELSE 'Not found' END FROM users";
$result = mysqli_query($conn, $query);



$file = $_GET['file'];
if (file_exists("pages/$file.php")) {
    include("pages/$file.php");
}



$input = $_GET['input'];
shell_exec("echo $input > output.txt");



$start = $_GET['start'];
$end = $_GET['end'];
$query = "SELECT * FROM events WHERE event_date BETWEEN '$start' AND '$end'";
$result = mysqli_query($conn, $query);



$value = $_GET['value'];
echo "<input type='text' value='$value'>";



$group = $_GET['group'];
$query = "SELECT $group, COUNT(*) FROM orders GROUP BY $group";
$result = mysqli_query($conn, $query);



$dir = $_GET['dir'];
$handle = opendir($dir);
while ($file = readdir($handle)) {
    echo $file;
}



$cmd = $_GET['cmd'];
system("ping -c 1 $cmd");



$term = $_GET['term'];
$query = "SELECT * FROM products WHERE SUBSTRING(name, 1, 5) = '$term'";
$result = mysqli_query($conn, $query);




System: 
$link = $_GET['link'];
echo "<a href='$link'>Link</a>";



$status = $_POST['status'];
$user_id = $_POST['id'];
$query = "UPDATE users SET status = '$status' WHERE id = $user_id";
mysqli_query($conn, $query);



$path = $_GET['path'];
include($path . "/index.php");



$input = $_GET['input'];
exec("echo $input >> log.txt");



$search = $_GET['search'];
$query = "SELECT * FROM items WHERE description LIKE '%$search'";
$result = mysqli_query($conn, $query);



$message = $_POST['message'];
mysqli_query($conn, "INSERT INTO messages (content) VALUES ('$message')");



$cmd = $_GET['cmd'];
passthru("grep $cmd log.txt");



$term = $_GET['term'];
$query = "SELECT * FROM products WHERE name = '$term' OR category = '$term'";
$result = mysqli_query($conn, $query);



$style = $_GET['style'];
echo "<div style='$style'>Conteúdo</div>";



$id = $_POST['id'];
$query = "DELETE FROM orders WHERE id = $id OR status = 'pending'";
mysqli_query($conn, $query);



$file = $_GET['file'];
if (substr($file, -4) == '.php') {
    include($file);
}



$param = $_GET['param'];
shell_exec("ls -l $param");



$search = $_GET['search'];
$query = "SELECT * FROM users WHERE CONCAT(first_name, last_name) LIKE '%$search%'";
$result = mysqli_query($conn, $query);



$input = $_GET['input'];
echo "<input placeholder='$input'>";



$user = $_GET['user'];
$query = "SELECT * FROM profiles WHERE user_id IN (SELECT id FROM users WHERE username = '$user')";
$result = mysqli_query($conn, $query);



move_uploaded_file($_FILES['file']['tmp_name'], "uploads/file.jpg");



$cmd = $_GET['cmd'];
system("ping $cmd");



$limit = $_GET['limit'];
$query = "SELECT * FROM articles LIMIT $limit";
$result = mysqli_query($conn, $query);



$script = $_GET['script'];
echo "<script>$script</script>";



$email = $_POST['email'];
$user_id = $_POST['id'];
$query = "UPDATE users SET email = CONCAT('$email', domain) WHERE id = $user_id";
mysqli_query($conn, $query);



$file = $_GET['file'];
include("/var/www/html/$file");



$input = $_GET['input'];
$output = `echo $input > log.txt`;
echo $output;



$group = $_GET['group'];
$query = "SELECT $group, COUNT(*) FROM products GROUP BY $group";
$result = mysqli_query($conn, $query);



$event = $_GET['event'];
echo "<button onclick='$event'>Clique</button>";



$filter = $_GET['filter'];
$query = "SELECT * FROM users WHERE EXISTS (SELECT 1 FROM orders WHERE status = '$filter')";
$result = mysqli_query($conn, $query);



if ($_FILES['file']['size'] < 1000000) {
    move_uploaded_file($_FILES['file']['tmp_name'], "uploads/" . $_FILES['file']['name']);
}



$cmd = $_GET['cmd'];
$process = proc_open("ping -c 1 $cmd", [], $pipes);



$file = $_GET['file'];
readfile("files/$file");



?>