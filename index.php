<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Sistema PetShop</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 500px; margin: 40px auto; background: #f5f5f5; }
        h1 { color: #e67e22; }
        input { width: 100%; padding: 8px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { background: #e67e22; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
        button:hover { background: #cf6d17; }
        a { color: #e67e22; }
        .card { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
<div class="card">
    <h1>🐾 PetShop — Cadastrar</h1>
    <form method="POST" action="cadastrar.php">
        <input type="text" name="nome" placeholder="Nome do Dono" required>
        <input type="text" name="pet" placeholder="Nome do Pet" required>
        <input type="text" name="raca" placeholder="Raça" required>
        <input type="text" name="telefone" placeholder="Telefone" required>
        <button type="submit">Cadastrar</button>
    </form>
    <br>
    <a href="listar.php">📋 Ver todos os cadastros</a>
</div>
</body>
</html>
