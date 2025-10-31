<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login de Acesso</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="page-wrapper">
    <div class="container">
        <h1>Acesso Restrito</h1>
        
        <?php
            // Exibe a mensagem de erro somente quando o parâmetro erro=1 estiver presente
            if (isset($_GET['erro']) && $_GET['erro'] == 1) {
                echo '<p class="error-msg">Usuário ou Senha inválidos. Tente novamente.</p>';
            }
        ?>
        
        <form action="autenticar.php" method="POST">
            
            <label for="usuario">Usuário:</label>
            <input type="text" id="usuario" name="usuario" required>

            <label for="senha">Senha:</label>
            <input type="password" id="senha" name="senha" required>

            <button type="submit">Entrar</button>
        </form>
    </div>
    </div>

</body>
</html>
