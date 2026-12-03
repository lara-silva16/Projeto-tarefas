<?php
require __DIR__ . '/config/database.php';


$sql = "SELECT id, titulo, descricao, status, criada_em FROM tarefas ORDER BY id DESC";
$stmt = $pdo->query($sql);
$tarefas = $stmt->fetchAll(PDO::FETCH_ASSOC);

function traduzStatus($valor) {
    $mapa = [
        'pendente' => 'Pendente',
        'em_andamento' => 'Em andamento',
        'concluida' => 'Concluída'
    ];
    return $mapa[$valor] ?? $valor;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Minhas tarefas</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color: #4B0082; color: white; }
        button { background: #4B0082; color: white; border: none; padding: 8px 16px; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>

    <h1>Minhas tarefas</h1>
    <a href="criar.php" style="background: #4B0082; color: white; padding: 8px 16px; border-radius: 4px; text-decoration: none; display: inline-block; margin-bottom: 20px;">Nova tarefa</a>


    <?php if (empty($tarefas)): ?>
        <p>Nenhuma tarefa cadastrada.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Título</th>
                    <th>Descrição</th>
                    <th>Status</th>
                    <th>Criada em</th>
                    <th>Ações</th>
                    
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tarefas as $tarefa): ?>
                <tr>
                    <td><?= htmlspecialchars($tarefa['id']) ?></td>
                    <td><?= htmlspecialchars($tarefa['titulo']) ?></td>
                    <td><?= htmlspecialchars($tarefa['descricao'] ?? '') ?></td>
                    <td><?= htmlspecialchars(traduzStatus($tarefa['status'])) ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($tarefa['criada_em'])) ?></td>
                <td>
                   <a href="editar.php?id=<?= $tarefa['id'] ?>">Editar</a>
             
                  <form action="excluir.php" method="POST" style="display:inline" onsubmit="return confirm('Tem certeza que deseja excluir esta tarefa?')">
                     onsubmit="return confirm('Excluir esta tarefa?');">
                  <input type="hidden" name="id" value="<?= $tarefa['id'] ?>">
                     <button type="submit" style="background:none; border:none; color:red; cursor:pointer; padding:0 8px">Excluir</button>
                  </form>
             
             
                </td>

                </tr>
                
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

</body>
</html>
