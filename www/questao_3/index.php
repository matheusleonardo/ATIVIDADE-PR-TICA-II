<?php

$produtos = [];

for ($i = 0; $i < 4; $i++) {
    echo "Digite o nome do produto " . ($i + 1) . ": ";
    $nome = trim(fgets(STDIN));

    echo "Digite a quantidade: ";
    $quantidade = (int)trim(fgets(STDIN));

    echo "Digite o preço unitario: ";
    $preco = (float)trim(fgets(STDIN));

    $total = $quantidade * $preco;

    $produtos[] = [
        'nome' => $nome,
        'quantidade' => $quantidade,
        'preco' => $preco,
        'total' => $total
    ];
}

echo "Nome\tQuantidade\tPreço\tTotal\n";
foreach ($produtos as $p) {
    echo $p['nome'] . "\t" . $p['quantidade'] . "\t\t" . number_format($p['preco'], 2) . "\t" . number_format($p['total'], 2) . "\n";
}
