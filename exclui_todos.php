<?php

    require 'conexao.php';

    $sql = "DELETE FROM users";

    mysqli_query($conexao,$sql);

    header("Location: listar.php");

    exit();

?>