<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado da Votação</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .placar {
            margin-top: 30px;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
            background-color: #f9f9f9;
        }
        .votos { font-weight: bold; color: #007bff; }
        .total { font-size: 1.2em; margin-top: 15px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Votação Processada!</h1>
        <?php
            // Define o caminho do arquivo de dados
            $arquivo = 'votos.txt';
            // Garante que o arquivo existe antes de ler
            if (!file_exists($arquivo)) {
                file_put_contents($arquivo, "0\n0");
            }
            // Verifica se um voto foi submetido via POST
            if (isset($_POST['opcao'])) {
                $voto_escolhido = $_POST['opcao'];// --- 1. LEITURA DOS DADOS ATUAIS DO ARQUIVO ---
                // file() lê o arquivo e retorna um array onde cada linha é um elemento.
                $dados_votos = file($arquivo, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
                // Converte as strings lidas em números inteiros (int)
                $votos_cachorro = (int)($dados_votos[0] ?? 0);
                $votos_gato     = (int)($dados_votos[1] ?? 0);
                // --- 2. LÓGICA DE INCREMENTO ---
                if ($voto_escolhido === 'cachorro') {
                    $votos_cachorro++;
                } elseif ($voto_escolhido === 'gato') {
                    $votos_gato++;
                }
                // --- 3. ESCRITA DOS NOVOS DADOS NO ARQUIVO ---
                // Cria a nova string de conteúdo (separando por quebra de linha \n)
                $novo_conteudo = $votos_cachorro . "\n" . $votos_gato;
                // file_put_contents sobrescreve o arquivo com os novos totais
                file_put_contents($arquivo, $novo_conteudo);
                // Exibe mensagem de sucesso
echo '<p style="color: green; font-weight: bold;">Seu voto em ' . 
htmlspecialchars($voto_escolhido) . ' foi registrado com sucesso!</p>';
            } else {
                // Se o acesso foi direto, apenas leia e exiba o placar
echo '<p style="color: orange;">Nenhum novo voto submetido. Exibindo placar atual.</p>';
            }
            // --- 4. EXIBIÇÃO DO PLACAR (Leitura final) --
            // Recarrega os dados (útil para exibir o placar mais atualizado)
            $dados_finais = file($arquivo, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            $final_cachorro = (int)($dados_finais[0] ?? 0);
            $final_gato     = (int)($dados_finais[1] ?? 0);
            $total_votos    = $final_cachorro + $final_gato;
            echo '<div class="placar">';
            echo '<h2>Placar Atual</h2>';
            echo '<p>Cachorro: <span class="votos">' . $final_cachorro . '</span> votos</p>';
            echo '<p>Gato: <span class="votos">' . $final_gato . '</span> votos</p>';
            echo '<p class="total">Total de votos: ' . $total_votos . '</p>';
            echo '</div>';
        ?>
 <p style="text-align: center; margin-top: 30px;">
    <a href="voto.html">Voltar para Votação</a></p>
    </div>
</body>
</html>