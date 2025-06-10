<?php
// Vulnerável a SQL Injection

// Recebe o usuário via GET
$user = $_GET['user'];

// Conexão simples com banco (exemplo)
$conn = new mysqli("localhost", "root", "", "meubanco");

// Query vulnerável - concatenacao direta da entrada do usuário
$sql = "SELECT * FROM usuarios WHERE nome = '$user'";

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "Usuario: " . $row["nome"] . " - Email: " . $row["email"] . "<br>";
    }
} else {
    echo "Nenhum usuario encontrado.";
}

$conn->close();
?>
