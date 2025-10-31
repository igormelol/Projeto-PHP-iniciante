<?php
    // Define o nome do arquivo de dados e as funções de manipulação JSON
    $arquivo_tarefas = 'tarefas.json';

    // --- FUNÇÕES AUXILIARES ---
    // Funções para simplificar a leitura e escrita (boa prática!)

    function lerTarefas($arquivo) {
        if (!file_exists($arquivo) || filesize($arquivo) === 0) {
            return [];
        }
        // 1. Lê o arquivo como uma string
        $json_data = file_get_contents($arquivo);
        // 2. Transforma a string JSON em um Array PHP
        return json_decode($json_data, true) ?: [];
    }

    function salvarTarefas($arquivo, $tarefas) {
        // 1. Transforma o Array PHP em uma string JSON formatada
        $json_data = json_encode($tarefas, JSON_PRETTY_PRINT);
        // 2. Sobrescreve o arquivo com o novo JSON
        file_put_contents($arquivo, $json_data);
    }


    // --- 1. Lógica para LER as tarefas (Estado inicial) ---
    $tarefas = lerTarefas($arquivo_tarefas);


    // --- 2. Lógica para ADICIONAR uma nova tarefa (via POST) ---
    if (isset($_POST['nova_tarefa']) && !empty(trim($_POST['nova_tarefa']))) {

        $nova_tarefa = trim($_POST['nova_tarefa']);

        // Adiciona a nova tarefa ao final do array PHP
        $tarefas[] = $nova_tarefa;

        // Salva o array modificado como JSON
        salvarTarefas($arquivo_tarefas, $tarefas);

        // Redireciona para evitar re-envio do formulário (F5)
        header("Location: index.php");
        exit;
    }


    // --- 3. Lógica para REMOVER uma tarefa (via GET) ---
    if (isset($_GET['remover']) && is_numeric($_GET['remover'])) {

        $indice_remover = (int)$_GET['remover'];

        // Verifica se o índice (posição) existe no array
        if (isset($tarefas[$indice_remover])) {
            // Função crucial: remove o elemento do array pelo índice
            unset($tarefas[$indice_remover]);

            // Função crucial: re-indexa o array (0, 1, 2...)
            // Se não fizer isso, o array fica com buracos (ex: [0 => item, 2 => item])
            $tarefas = array_values($tarefas);

            // Salva o array modificado
            salvarTarefas($arquivo_tarefas, $tarefas);
        }

        // Redireciona para evitar re-envio do link de remoção
        header("Location: index.php");
        exit;
    }

    // O restante é a parte HTML da interface
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>To-Do List (JSON & Exclusão)</title>
    <link rel="stylesheet" href="style.css">
    
</head>
<body>

    <div class="page-wrapper">
    <div class="container wide">

        <h1>Minha To-Do List com JSON</h1>

        <form action="index.php" method="POST" class="add-form">
            <input type="text" name="nova_tarefa" placeholder="Nova tarefa..." required>
            <button type="submit">Adicionar</button>
        </form>

        <hr>

        <?php if (empty($tarefas)): ?>
            <p class="empty-list">Parabéns! Nenhuma tarefa pendente.</p>
        <?php else: ?>
            <ul class="todo-list">
                <?php foreach ($tarefas as $indice => $tarefa): ?>
                    <li>
                        <?php echo htmlspecialchars($tarefa); ?>
                        <a href="index.php?remover=<?php echo $indice; ?>" class="remove-btn">
                            Remover
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

    </div>
    </div>

</body>
</html>