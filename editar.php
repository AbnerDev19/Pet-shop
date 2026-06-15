<?php
include("conexao.php");
$id = $_GET["id"];
$sql = "SELECT * FROM clientes_pet WHERE ID = $id";
$resultado = mysqli_query($conexao, $sql);
$cliente = mysqli_fetch_assoc($resultado);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Cadastro</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 500px; margin: 40px auto; background: #f5f5f5; }
        h1 { color: #3498db; }
        input { width: 100%; padding: 8px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { background: #3498db; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
        button:hover { background: #2980b9; }
        a { color: #e67e22; }
        .card { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
<div class="card">
    <h1>✏️ Editar Cadastro</h1>
    <form method="POST" action="atualizar.php">
        <input type="hidden" name="id" value="<?php echo $cliente['ID']; ?>">
        <input type="text" name="nome" value="<?php echo $cliente['NOME']; ?>" placeholder="Nome do Dono">
        <input type="text" name="pet" value="<?php echo $cliente['PET']; ?>" placeholder="Nome do Pet">
        <input type="text" name="raca" value="<?php echo $cliente['RACA']; ?>" placeholder="Raça">
        <input type="text" name="telefone" value="<?php echo $cliente['TELEFONE']; ?>" placeholder="Telefone">
        <button type="submit">Salvar alterações</button>
    </form>
    <br>
    <a href="listar.php">← Voltar para lista</a>
</div>
</body>
</html>
