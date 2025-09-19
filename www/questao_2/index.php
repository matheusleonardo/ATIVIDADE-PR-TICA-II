<?php

$numeros = [];
$pares = [];
$impares = [];

for ($i = 0; $i < 10; $i++) {
    echo "Digite o numero " . ($i + 1) . ": ";
    $num = (int)trim(fgets(STDIN));
    $numeros[] = $num;

    if ($num % 2 == 0) {
        $pares[] = $num;
    } else {
        $impares[] = $num;
    }
}

echo "Numeros pares:\n";
print_r($pares);

echo "Numeros impares:\n";
print_r($impares);
