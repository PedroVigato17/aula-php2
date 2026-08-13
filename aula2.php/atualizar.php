<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    require ("conexao.php");
    $id = $_POST['id'];
    $nome = $_POST['nome'];
    $cpf = $_POST['cpf'];
    $cadastro = $_POST['cadastro'];

    $sql = "UPDATE clientes SET nome=?, cpf=?, cadastro=? WHERE idcliente=?";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("sssi", $nome, $cpf, $cadastro, $id);
    $stmt->execute();
    header("Location: index.php");
    ?>
</body>
</html>