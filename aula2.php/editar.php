<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php
    require 'conexao.php';
    $id = $_GET['id'];
    $sql = "SELECT * FROM clientes WHERE idcliente = ?";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    ?>
    <h1>Editar Cliente</h1>
    <form METHOD="POST" ACTION="atualizar.php">
        <input type="hidden" name="id" value="<?= $row['idcliente'] ?>">
        Nome: <input type="text" name="nome" value="<?= $row['nome'] ?>" required><br><br>
        CPF: <input type="text" name="cpf" value="<?= $row['cpf'] ?>" required><br><br>
        Cadastro: <input type="date" name="cadastro" value="<?= $row['cadastro'] ?>" required><br><br>
        <input type="submit" value="Salvar">
</form>
</body>
</html>