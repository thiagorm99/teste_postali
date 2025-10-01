<?php
// Simulação do JSON retornado pela API
$retorno_api = json_encode(
    [
        ["nome" => "João", "idade" => 50],
        ["nome" => "Pedro", "idade" => 23],
        ["nome" => "Pedro", "idade" => 43],
        ["nome" => "Maria", "idade" => 43],
        ["nome" => "Ana", "idade" => 62],
    ],
    JSON_UNESCAPED_UNICODE
);

// 1 - Transformar o JSON em array
$dados_array = json_decode($retorno_api, true);

// 2 - Mostrar o array original
echo "<h3>Dados originais</h3>";
foreach ($dados_array as $pessoa) {
    echo "Nome: $pessoa[nome] | Idade: $pessoa[idade] <br>";
}

// 3 - Função de comparação para ordenar valores
function comparacao($a, $b)
{
    if ($a['idade'] == $b['idade']) {
        return ($a['nome'] < $b['nome']) ? -1 : 1;
    }
    return ($a['idade'] < $b['idade']) ? -1 : 1;
}

// 4 - Ordenar e mostrar o resultado
usort($dados_array, 'comparacao');
echo "<h3>Array ordenado</h3>";
foreach ($dados_array as $pessoa) {
    echo "Nome: $pessoa[nome] | Idade: $pessoa[idade] <br>";
}
