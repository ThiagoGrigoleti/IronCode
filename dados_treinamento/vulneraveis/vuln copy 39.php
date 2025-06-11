<?php
/*
 * ARQUIVO DE TESTE PROPOSITADAMENTE VULNERÁVEL
 * Contém duas falhas de segurança: SQL Injection e Cross-Site Scripting (XSS).
 */

// Simulação de uma conexão com o banco de dados
// Em um cenário real, as credenciais estariam em um arquivo de configuração seguro.
@$conn = new mysqli("localhost", "root", "", "meu_banco_de_dados");
if ($conn->connect_error) {
    // Apenas para o teste funcionar sem um banco de dados real.
    // Em produção, isso seria um erro fatal.
}

// Pega os parâmetros diretamente da URL sem qualquer tipo de filtro ou sanitização.
$user_id = $_GET['id'];
$username_display = $_GET['nome'];

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Perfil do Usuário</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        .container { border: 1px solid #ccc; padding: 15px; }
        .error { color: red; font-weight: bold; }
    </style>
</head>
<body>

<div class="container">
    <?php
    // --- VULNERABILIDADE #1: Cross-Site Scripting (XSS) ---
    // O nome do usuário é impresso diretamente no HTML.
    // Um atacante pode injetar tags <script> na URL.
    echo '<h1>Perfil de: ' . $username_display . '</h1>';
    ?>

    <hr>

    <h3>Detalhes do Usuário:</h3>
    <div>
        <?php
        // --- VULNERABILIDADE #2: SQL Injection ---
        // A variável $user_id, vinda diretamente da URL, é concatenada na query.
        // Isso permite que um atacante manipule a consulta ao banco de dados.
        $sql_query = "SELECT id, nome, email FROM usuarios WHERE id = $user_id";

        echo "<p>Executando a seguinte query vulnerável:</p>";
        echo "<code>" . htmlspecialchars($sql_query, ENT_QUOTES, 'UTF-8') . "</code>";

        // A linha abaixo executaria a query vulnerável
        // $result = $conn->query($sql_query);
        // if ($result && $result->num_rows > 0) {
        //     // ... código para exibir resultados ...
        // } else {
        //     echo "<p class='error'>Usuário não encontrado ou erro na query.</p>";
        // }
        ?>
    </div>
</div>

</body>
</html>

<?php
if ($conn && !$conn->connect_error) {
    $conn->close();
}
?>
