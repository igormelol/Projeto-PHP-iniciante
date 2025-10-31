<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sua Fatura</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .total-row td {
            font-weight: bold;
            font-size: 1.3em;
            background-color: #ffeaa7; /* Cor de destaque para o total */
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Fatura Detalhada</h1>
        <?php
// Variável para armazenar o total geral de todos os itens
            $totalGeral = 0;
            
            // Inicia a tabela HTML da fatura
            echo '<table>';
echo '<thead><tr><th>Produto</th><th>Preço Unitário</th>
<th>Quantidade</th><th>Subtotal</th></tr></thead>';
            echo '<tbody>';
            // Loop para processar os 3 itens
            // A variável $i vai de 1 a 3 para acessar os campos produto1, preco1, etc.
            for ($i = 1; $i <= 3; $i++) {
                // 1. Receber e preparar as variáveis para o item atual
                // O uso de 'filter_input' é uma boa prática para garantir que os dados são numéricos
                $produto = htmlspecialchars($_POST["produto$i"] ?? ''); // Nome do produto
                $preco = filter_input(INPUT_POST, "preco$i", FILTER_VALIDATE_FLOAT) ?: 0;
                $quantidade = filter_input(INPUT_POST, "qtd$i", FILTER_VALIDATE_INT) ?: 0;

                // 2. Lógica Condicional: Processa o item apenas se houver quantidade e produto
                if ($produto !== '' && $quantidade > 0 && $preco > 0) {   
                    // CÁLCULO: Subtotal do item
                    $subtotal = $preco * $quantidade;                
                    // Adiciona o subtotal ao total geral
                    $totalGeral += $subtotal;                  
                    // 3. Geração de HTML com Formatação Monetária
                    echo '<tr>';
                    echo '<td>' . $produto . '</td>';                 
                    // number_format(valor, casas decimais, separador decimal, separador de milhar)
                    echo '<td>R$ ' . number_format($preco, 2, ',', '.') . '</td>';
                    echo '<td>' . $quantidade . '</td>';
                    echo '<td>R$ ' . number_format($subtotal, 2, ',', '.') . '</td>';
                    echo '</tr>';
                }
            }           
            // 4. Exibir o Total Geral
            echo '<tr class="total-row">';
            echo '<td colspan="3">TOTAL GERAL:</td>';
            echo '<td>R$ ' . number_format($totalGeral, 2, ',', '.') . '</td>';
            echo '</tr>';
            echo '</tbody>';
            echo '</table>';
        ?>
<p style="text-align: center; margin-top: 30px;">
    <a href="orcamento.html">Novo Orçamento</a></p>
    </div>
</body>
</html>