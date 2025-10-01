<?php
// Simulação do JSON retornado pela API
$retorno_api = json_encode(
    [
        ["cpf" => "143.824.350-21", "amount" => 34.5],
        ["cpf" => "797.853.370-06", "amount" => 12],
        ["cpf" => "79785337006", "amount" => 23.16],
        ["cpf" => "143.824.350-21", "amount" => 46.4],
        ["cpf" => "88835414059", "amount" => 26.2],
        ["cpf" => "888.354.140-59", "amount" => 199.9],
        ["cpf" => "797.853.370-06", "amount" => 18.16],
    ]
);

// 1 - Transformar o JSON em array
$dados_array = json_decode($retorno_api, true);

// 2 - Somar os valores de compras por CPF
$totais = [];
foreach ($dados_array as $venda) {
    // remover caracteres que não são números
    $cpf = preg_replace('/\D/', '', $venda['cpf']);

    if (!isset($totais[$cpf])) {
        $totais[$cpf] = 0;
    }
    $totais[$cpf] += $venda['amount'];
}

// 3 - Mostrar o resultado total por CPF
echo "<h3>Totais por CPF</h3>";
foreach ($totais as $cpf => $total) {
    echo "CPF: $cpf | Total de compras: R$ " . number_format($total, 2, ',', '.') . "<br>";
}