<?php

// Exemplo de leitura de JSON
function lerDados($arquivo) {
    //uma função para ler os dados do parametro (variável $arquivo)
    $conteudo = file_get_contents($arquivo);
    //define a varíavel $conteudo como o conteudo do $arquivo
    return json_decode($conteudo, true);
    //retorna o conteudo da variável $conteudo, passando de jso pra txt
}

// Exemplo de escrita em JSON
function salvarDados($arquivo, $dados) {
    //uma função q salva o parâmetro $dados no arquivo $arquivo
    $conteudo = json_encode($dados, JSON_PRETTY_PRINT);
    //define o conteudo como os dados indicados em json formatado
    file_put_contents($arquivo, $conteudo);
    //insere os arquivos $conteúdo em $arquivo
}

function limparDados($dado) {
    $conteudo = trim(htmlspecialchars($dado));
    return $conteudo;
}