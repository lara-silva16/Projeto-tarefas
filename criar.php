<?php
require __DIR__ . '/config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = $_POST['titulo'] ?? '';
    $descricao = $_POST['descricao'] ?? '';
    
    if (!empty($titulo)) {
        $sql = "INSERT INTO tarefas (titulo, descricao, status) VALUES (?, ?, 'pendente')";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$titulo, $descricao]);
        
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Nova Tarefa</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        form { max-width: 500px; margin-top: 20px; }
        label { display: block; margin-top: 15px; font-weight: bold; }
        input, textarea { width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px; }
        button { background: #4B0082; color: white; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; margin-top: 20px; }
        a { display: inline-block; margin-top: 20px; color: #4B0082; text-decoration: none; }
    </style>
</head>
<body>

    <h1>Nova Tarefa</h1>

    <form method="POST" action="criar.php">
        <label for="titulo">Título * (máximo 100 caracteres):</label>
        <input type="text" id="titulo" name="titulo" maxlength="100" oninput="document.getElementById('contador').textContent = this.value.length + '/100'">
        <small id="contador">0/100</small>

        <label for="descricao">Descrição:</label>
        <textarea id="descricao" name="descricao" rows="4"></textarea>

        <button type="submit">Cadastrar</button>
    </form>

    <a href="index.php">← Voltar para a lista</a>

</body>
</html>
