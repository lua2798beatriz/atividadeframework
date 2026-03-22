<?php include 'conexao.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <title>Escritório - Gestão de Funcionários</title>
</head>
<body>
    <h1>Sistema do Escritório</h1>
    
    <!-- FORMULÁRIO DE CADASTRO (CREATE) -->
    <form method="POST">
        <input type="text" name="nome" placeholder="Nome do Funcionário" required>
        <input type="text" name="cargo" placeholder="Cargo">
        <button type="submit" name="cadastrar">Cadastrar</button>
    </form>

    <?php
    if(isset($_POST['cadastrar'])){
        $nome = $_POST['nome'];
        $cargo = $_POST['cargo'];
        $conn->query("INSERT INTO funcionarios (nome, cargo) VALUES ('$nome', '$cargo')");
        header("Location: index.php"); // Recarrega a página
    }
    ?>

    <hr>
    <h2>Lista de Funcionários</h2>
    <table border="1">
        <tr>
            <th>ID</th> <th>Nome</th> <th>Cargo</th> <th>Ações</th>
        </tr>
        <?php
        $dados = $conn->query("SELECT * FROM funcionarios");
        while($row = $dados->fetch_assoc()){
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['nome']}</td>
                    <td>{$row['cargo']}</td>
                    <td><a href='?excluir={$row['id']}'>Excluir</a></td>
                  </tr>";
        }
        ?>
    </table>

    <?php
    if(isset($_GET['excluir'])){
        $id = $_GET['excluir'];
        $conn->query("DELETE FROM funcionarios WHERE id=$id");
        header("Location: index.php");
    }
    ?>
</body>
</html>
