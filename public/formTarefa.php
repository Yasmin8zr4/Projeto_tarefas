<?php
session_start();

if(!isset($_SESSION['usuario'])) {
    header("Location: public/formLogin.php");
    exit;
}
?> 

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar Tarefa</title>
</head>
<body>
    <h1>Nova Tarefa</h1>

    <form action="../actions/cadastroTarefas.php" method="post">
        <!-- 
            -- email_usuario
            -- conteudo da tarefa
            -- id_tarefa
        -->

        <input type="text" name="titulo" placeholder="Digite sua tarefa"><br><br>
        <textarea name="descricao" placeholder="Descrição da Tarefa"></textarea><br>
        <input type="submit" value="Cadastrar Tarefa">
    </form>
</body>
</html>