<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabuada Gerada</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <?php
            // 1. Verifica se o número foi enviado via POST
            if (isset($_POST['numero']) && is_numeric($_POST['numero'])) {
                // Converte a entrada para um número inteiro
                $numero = (int)$_POST['numero'];
                echo '<h1>Tabuada do ' . htmlspecialchars($numero) . '</h1>';
                // Inicia a tabela HTML
                echo '<table>';
                echo '<thead><tr><th>Operação</th><th>Resultado</th></tr></thead>';
                echo '<tbody>';
                // 2. O LAÇO DE REPETIÇÃO: GERA AS LINHAS DA TABUADA
                // O laço FOR vai de $i = 1 até $i = 10
                for ($i = 1; $i <= 10; $i++) {
                    // Calcula o resultado da multiplicação
                    $resultado = $numero * $i;
                    // Imprime uma nova linha (<tr>) e as células (<td>)
                    echo '<tr>';
                    echo '<td>' . $numero . ' x ' . $i . '</td>';
                    echo '<td>' . $resultado . '</td>';
                    echo '</tr>';
                }
                // Fecha o corpo e a tabela HTML
                echo '</tbody>';
                echo '</table>';
            } else {
                // Mensagem de erro se o acesso for direto ou o campo estiver vazio/inválido
 echo '<h1>Erro!</h1>';
 echo '<p style="color: red;">Por favor, digite um número válido no formulário.</p>';
            }
        ?>
<p style="text-align: center; margin-top: 30px;"><a href="tabuada.html">Gerar Nova Tabuada</a></p>
    </div>
</body>
</html>