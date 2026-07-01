<?php

    require 'conexao.php';

    $sql = "SELECT * FROM users";
    $result = mysqli_query($conexao,$sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listagem do Banco</title>
</head>
    <link rel="stylesheet" href="style.css">
<body>
    <header>
        <h1>Usuarios cadastrado no sistema</h1>
    </header>

    <div style="color:#FFFFFF">
        <?php while($linha = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?=htmlspecialchars($linha['name'])?></td>
                <td><?=htmlspecialchars($linha['email'])?></td>
                <td><?=htmlspecialchars($linha['data_cad'])?></td>
            </tr><br>
            <form action="exclui_um.php" method="POST">
                <input type="hidden" name="id" value="<?=$linha['id']?>">
                <button type="submit" name="exclui_um">Excluir</button>
            </form>
        <?php endwhile; ?>
    </div>
    <br>
    <form action="exclui_todos.php" method="post">
        <button type="submit" name="exclui_um">Excluir todos</button>
    </form>
</body>
</html>