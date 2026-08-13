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
    $nome = $_POST['nome'];
    $cpf = $_POST['cpf'];
    $cadastro = $_POST['cadastro'];

    $sql = "INSERT INTO clientes (nome, cpf, cadastro) VALUES (?, ?, ?)";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("sss", $nome, $cpf, $cadastro);
    $stmt->execute();
    header("Location: index.php");
    ?>
    
</body>
</html>