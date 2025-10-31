<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seu Cartão de Visita</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="container">

    
        <h1>Cartão Gerado com Sucesso!</h1>
        
        <?php
            // 1. Receber os dados do formulário usando $_POST
            
            // Verifica se o formulário foi submetido (se os campos existem)
            if (isset($_POST['nome'], $_POST['cargo'])) {
                
                // Armazena os dados em variáveis PHP (melhor prática)
                $nome = $_POST['nome'];
                $cargo = $_POST['cargo'];
                $telefone = $_POST['telefone'] ?? 'Não Informado'; // Usa valor padrão se não houver telefone
                $cor = $_POST['cor'];

                // 2. Gerar o HTML do cartão usando as variáveis PHP
                echo '<div class="card" style="border-top: 5px solid ' . $cor . ';">';
                    echo '<div class="line" style="background-color: ' . $cor . ';"></div>';
                    echo '<h2>' . htmlspecialchars($nome) . '</h2>';
                    echo '<p style="color: ' . $cor . '; font-weight: bold;">' . htmlspecialchars($cargo) . '</p>';
                    echo '<hr>';
                    echo '<p>&#9990; ' . htmlspecialchars($telefone) . '</p>';
                    
                    // Adicionando um pequeno foco de JavaScript:
                    echo '<p style="margin-top: 20px; font-size: 0.9em; cursor: pointer;" onclick="alert(\'Dados copiados!\')">Clique para copiar</p>';
                echo '</div>';
                
            } else {
                // Se o usuário acessar a página diretamente sem submeter o formulário
                echo '<p style="color: red;">Erro: Nenhum dado de formulário foi recebido. Por favor, volte e preencha o formulário.</p>';
            }
        ?>
        
        <p style="text-align: center; margin-top: 30px;"><a href="index.html">Criar Novo Cartão</a></p>

    </div>

</body>
</html>