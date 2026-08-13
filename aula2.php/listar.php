<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Clientes</title>
</head>
<body>
    <?php
    require ("conexao.php");
    $result = $conexao->query("SELECT * FROM clientes ORDER BY idcliente ASC");
    echo "<table border='1'>";
    echo "<tr><th>ID</th><th>Nome</th><th>CPF</th><th>Cadastro</th><th>Ações</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['idcliente'] . "</td>";
        echo "<td>" . $row['nome'] . "</td>";
        echo "<td>" . $row['cpf'] . "</td>";
        echo "<td>" . $row['cadastro'] . "</td>";
        echo "<td>
            <a href='editar.php?id=" . $row['idcliente'] . "'>Editar</a> |
            <a href='excluir.php?id=" . $row['idcliente'] . "'>Excluir</a>
        </td>";
        echo "</tr>";
    }
    echo "</table>";
    ?>
</body>
</html>