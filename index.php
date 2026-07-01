<?php
    require 'conexao.php';
?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INDEX</title>
</head>
<link rel="stylesheet" href="style.css">
<body>
    <header>
        <h1>CADASTRO DE USUARIO</h1>
    </header>
    <section>
        <form action="cadastro.php" method="POST">
            <label for="name">Nome</label>
            <input type="text" name="name">
            <label for="email">Email</label>
            <input type="email" name="email">
            <label for="data_cad">Data de cadastro</label>
            <input type="date" name="data_cad">
            <button type="submit" name="envia_cad">Enviar</button>
        </form>
    </section>
</body>
</html>