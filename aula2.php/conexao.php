<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $hostname = "localhost";
    $username = "root";
    $password = "";
    $database = "locadora";

    $conexao = new mysqli($hostname, $username, $password, $database);
    if ($conexao->connect_error){
        die("Falha na conexão: " . $conexao->connect_error);
    }
    echo("conectado ao banco de dados!");
    ?>
</body>
</html>