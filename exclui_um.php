<?php

    require 'conexao.php';

    if(isset($_POST['id'])){
        $id = mysqli_real_escape_string($conexao,$_POST['id']);

        $sql = "DELETE FROM users WHERE id='$id'";

        mysqli_query($conexao,$sql);


        header("Location: listar.php");
        exit();
    }

?>