<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seletor de Tema Dinâmico</title>
    
    <?php
        // 1. Defina o tema padrão como 'claro'
        $tema = 'claro';
        // 2. Verifique se o parâmetro 'tema' foi passado via URL ($_GET)
        if (isset($_GET['tema'])) {
            // Se sim, atualize a variável $tema com o valor da URL
            $tema = $_GET['tema'];
        }
        // 3. Use a variável $tema para incluir a folha de estilo correta
        if ($tema === 'escuro') {
            echo '<link rel="stylesheet" href="escuro.css">';
        } else {
            // Se não for 'escuro', usa o padrão (claro.css)
            echo '<link rel="stylesheet" href="claro.css">';
        }
    ?>
</head>
<body>
    <div class="container">
        <h1>Título da Página</h1>
        <p>Este é o conteúdo principal da página. Observe como o PHP muda a folha de estilo completa!</p>
        <div class="opcoes">
            <a href="index.php?tema=claro" class="btn claro">Tema Claro</a>
            <a href="index.php?tema=escuro" class="btn escuro">Tema Escuro</a>
        </div>
    </div>

</body>
</html>