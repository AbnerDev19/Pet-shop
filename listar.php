<?php include("conexao.php"); ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Lista de Pets</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 900px; margin: 40px auto; background: #f5f5f5; }
        h1 { color: #e67e22; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 6px rgba(0,0,0,0.1); }
        th { background: #e67e22; color: white; padding: 12px; text-align: left; }
        td { padding: 10px 12px; border-bottom: 1px solid #eee; }
        tr:hover td { background: #fff8f0; }
        a.btn-editar { background: #3498db; color: white; padding: 5px 12px; border-radius: 4px; text-decoration: none; }
        a.btn-excluir { background: #e74c3c; color: white; padding: 5px 12px; border-radius: 4px; text-decoration: none; }
        a.btn-novo { background: #e67e22; color: white; padding: 10px 18px; border-radius: 4px; text-decoration: none; display: inline-block; margin-bottom: 20px; }
    </style>
</head>
<body>
    <h1>🐾 PetShop — Cadastros</h1>
    <a class="btn-novo" href="index.php">+ Cadastrar novo</a>
    <table>
        <tr>
            <th>ID</th>
            <th>Dono</th>
            <th>Pet</th>
            <th>Raça</th>
            <th>Telefone</th>
            <th>Editar</th>
            <th>Excluir</th>
        </tr>
        <?php
        $sql = "SELECT * FROM clientes_pet";
        $resultado = mysqli_query($conexao, $sql);
        while ($cliente = mysqli_fetch_assoc($resultado)) {
        ?>
        <tr>
            <td><?php echo $cliente["ID"]; ?></td>
            <td><?php echo $cliente["NOME"]; ?></td>
            <td><?php echo $cliente["PET"]; ?></td>
            <td><?php echo $cliente["RACA"]; ?></td>
            <td><?php echo $cliente["TELEFONE"]; ?></td>
            <td><a class="btn-editar" href="editar.php?id=<?php echo $cliente['ID']; ?>">Editar</a></td>
            <td><a class="btn-excluir" href="excluir.php?id=<?php echo $cliente['ID']; ?>" onclick="return confirm('Tem certeza que deseja excluir?')">Excluir</a></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
