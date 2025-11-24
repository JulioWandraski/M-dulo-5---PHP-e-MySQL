<?php
// ==============================================
// ARQUIVO: autor_atualizar.php
// Descrição: Processa a edição/atualização de um autor no banco de dados
// Banco de dados: biblioteca
// ==============================================

// Configurações de conexão com o banco
$host = "localhost";
$user = "root";      // altere se necessário
$pass = "";          // altere se tiver senha
$dbname = "biblioteca";

// Conexão com o banco de dados
$conn = new mysqli($host, $user, $pass, $dbname);

// Verifica se ocorreu erro na conexão
if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}

// Verifica se o formulário foi enviado via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Coleta e sanitiza os dados recebidos do formulário
    $id = intval($_POST["id"]);
    $nome = trim($_POST["nome"]);
    $nacionalidade = trim($_POST["nacionalidade"]);
    $data_nascimento = trim($_POST["data_nascimento"]);
    $biografia = trim($_POST["biografia"]);

    // Verifica se o ID e o nome foram fornecidos
    if (empty($id) || empty($nome)) {
        echo "<p style='color:red;'>Erro: ID ou Nome do autor não informados!</p>";
        exit;
    }

    // Prepara a query de atualização com segurança (SQL Injection Safe)
    $stmt = $conn->prepare("
        UPDATE autores 
        SET nome = ?, nacionalidade = ?, data_nascimento = ?, biografia = ?, updated_at = NOW()
        WHERE id = ?
    ");

    if ($stmt) {
        $stmt->bind_param("ssssi", $nome, $nacionalidade, $data_nascimento, $biografia, $id);

        if ($stmt->execute()) {
            echo "<p style='color:green;'>Autor atualizado com sucesso!</p>";
            echo "<a href='autores_listar.php'>Voltar à lista de autores</a>";
        } else {
            echo "<p style='color:red;'>Erro ao atualizar autor: " . $stmt->error . "</p>";
        }

        $stmt->close();
    } else {
        echo "<p style='color:red;'>Erro ao preparar atualização: " . $conn->error . "</p>";
    }
}

// Fecha conexão
$conn->close();
?>