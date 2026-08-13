<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Cadastro de clientes</h2>
    <FORM METHOD="POST" ACTION="cadastrar.php">
        Nome: <input type="text" name="nome" required><br><br>
        CPF: <input type="text" name="cpf" required><br><br>
        Cadastro: <input type="date" name="cadastro" required><br><br>
        <input type="submit" value="Cadastrar">  
        <input type="reset" value="Limpar Formulário">  
    </FORM>
    <hr>
    <!-- Listagem de clientes -->
     <h2>Listagem de clientes</h2>
    <?php include 'listar.php'; ?>

</body>
</html>