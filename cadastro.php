<?php

    require 'conexao.php';

    if(isset($_POST['envia_cad'])){
        $nome = mysqli_real_escape_string($conexao, trim($_POST['name']));
        $email = mysqli_real_escape_string($conexao, trim($_POST['email']));
        $data_cad = mysqli_real_escape_string($conexao, trim($_POST['data_cad']));

        $sql = "INSERT INTO users (name,email,data_cad) VALUES ('$nome','$email','$data_cad')";

        if(mysqli_query($conexao,$sql)){
            header('Location: listar.php');
            exit;
        }else{
            echo "erro ao cadastrar" . mysqli_error($conexao);
        }
    }

?>