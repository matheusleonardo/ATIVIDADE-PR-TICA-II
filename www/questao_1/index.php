<?php

$frutas = [];

for ($i = 0; $i < 5; $i++) {
    echo "Digite a fruta " . ($i + 1) . ": ";
    $fruta = trim(fgets(STDIN));
    $frutas[] = $fruta;
}

sort($frutas);

echo "Frutas em ordem falnabética:\n";
foreach ($frutas as $f) {
    echo $f . "\n";
}
