<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Usuários</title>
</head>
<body>
    <h1>Cadastrar Novo Usuário</h1>
    
    <form action="../actions/cadastroUsuarios.php" method="post">
        <!-- envia as informações do formulário para o arquivo "cadastroUsuarios" em método "post" ap´s o envio
        -->
        <input type="text" name="nome" placeholder="Nome de Usuário"><br><br>
        <input type="email" name="email" placeholder="Email"><br><br>
        <input type="password" name="senha" placeholder="Senha"><br><br>
        <input type="submit" value="Cadastrar">
    </form>
</body>
</html>