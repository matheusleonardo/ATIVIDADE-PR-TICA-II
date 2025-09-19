<?php

$m1 = [];
$m2 = [];
$resultado = [];

echo "Digite os valores da primeira matriz:\n";
for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        echo "Matriz 1 [$i][$j]: ";
        $m1[$i][$j] = (int)trim(fgets(STDIN));
    }
}

echo "Digite os valores da segunda matriz:\n";
for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        echo "Matriz 2 [$i][$j]: ";
        $m2[$i][$j] = (int)trim(fgets(STDIN));
    }
}

for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        $resultado[$i][$j] = $m1[$i][$j] + $m2[$i][$j];
    }
}

echo "Matriz resultante:\n";
for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        echo $resultado[$i][$j] . "\t";
    }
    echo "\n";
}
