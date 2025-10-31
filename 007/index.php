<?php
    // Define o nome do arquivo de dados
    $arquivo_tarefas = 'tarefas.txt';

    // --- 1. Lógica para ADICIONAR uma nova tarefa ---
    if (isset($_POST['nova_tarefa']) && !empty(trim($_POST['nova_tarefa']))) {
        
        $nova_tarefa = trim($_POST['nova_tarefa']);
        
        // Adiciona a nova tarefa ao final do arquivo, com uma quebra de linha (\n)
        // O FILE_APPEND garante que o conteúdo antigo não seja apagado
        file_put_contents($arquivo_tarefas, $nova_tarefa . "\n", FILE_APPEND);
        
        // Opcional: Redireciona para evitar re-envio do formulário (F5)
        header("Location: index.php");
        exit;
    }

    // --- 2. Lógica para LER e EXIBIR as tarefas ---
    
    // file_exists verifica se o arquivo existe antes de tentar lê-lo
    if (file_exists($arquivo_tarefas)) {
        // file() lê o arquivo e transforma cada linha em um item de um array
        $tarefas = file($arquivo_tarefas, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    } else {
        // Se o arquivo não existe ou está inacessível
        $tarefas = [];
    }

    // O restante é a parte HTML da interface
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minha To-Do List</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="page-wrapper">
    <div class="container wide">

        <h1>Minha Lista de Tarefas</h1>
        
        <form action="index.php" method="POST" class="add-form">
            <input type="text" name="nova_tarefa" placeholder="Nova tarefa..." required>
            <button type="submit">Adicionar</button>
        </form>

        <hr>

        <?php if (empty($tarefas)): ?>
            <p class="empty-list">Parabéns! Nenhuma tarefa pendente.</p>
        <?php else: ?>
            <ul class="todo-list">
                <?php foreach ($tarefas as $tarefa): ?>
                    <li>
                        <?php echo htmlspecialchars($tarefa); ?>
                        </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

    </div>
    </div>

</body>
</html>