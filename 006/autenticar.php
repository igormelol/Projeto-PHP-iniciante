<?php
    // O PHP NUNCA DEVE ENVIAR CÓDIGO HTML ANTES DA FUNÇÃO header()!
    // Por isso, este arquivo começa diretamente com PHP.

    // 1. Defina as credenciais corretas (Simulação de um Banco de Dados)
    $usuario_correto = "admin";
    $senha_correta   = "123456"; // Em um projeto real, JAMAIS armazene a senha assim!

    // 2. Receber os dados do formulário via POST
    $usuario_digitado = $_POST['usuario'] ?? ''; // Coalescência nula para evitar erro
    $senha_digitada   = $_POST['senha'] ?? '';
    
    // 3. Lógica de Autenticação: Verificação de credenciais
    if ($usuario_digitado === $usuario_correto && $senha_digitada === $senha_correta) {
        
        // --- CAMINHO DE SUCESSO ---
        
        // Vamos exibir a mensagem secreta diretamente nesta página
        ?>

        <!DOCTYPE html>
        <html lang="pt-BR">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Área Restrita</title>
            <link rel="stylesheet" href="style.css">
        </head>
        <body>
            <div class="page-wrapper">
            <div class="container wide">
                <h1>Bem-vindo(a), <?php echo htmlspecialchars($usuario_digitado); ?>!</h1>
                
                <div class="secreto">
                    <h2>MENSAGEM SECRETA:</h2>
                    <p>O PHP permite que apenas usuários autorizados acessem esta informação!</p>
                </div>
                
                <p style="text-align: center; margin-top: 30px;">
                    <a href="login.php">Fazer Logout (Voltar)</a>
                </p>
            </div>
            </div>
        </body>
        </html>

        <?php
        
    } else {
        
        // --- CAMINHO DE ERRO ---
        
    // Usamos a função header() para redirecionar o usuário de volta
    // O parâmetro 'erro=1' é passado via GET para que o login.php saiba que houve um erro
    header("Location: login.php?erro=1");
        
        // É importante usar 'exit' ou 'die' após um redirecionamento com header
        exit;
    }
?>