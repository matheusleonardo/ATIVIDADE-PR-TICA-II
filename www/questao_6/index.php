<?php

function areaQuadrado($lado) {
    return $lado * $lado;
}

function areaRetangulo($base, $altura) {
    return $base * $altura;
}

function areaCirculo($raio) {
    return pi() * ($raio * $raio);
}

echo "Escolha a figura geometrica para calcular a area (quadrado, retangulo, circulo): ";
$figura = strtolower(trim(fgets(STDIN)));

switch ($figura) {
    case 'quadrado':
        echo "Digite o valor do lado: ";
        $lado = (float)trim(fgets(STDIN));
        $area = areaQuadrado($lado);
        echo "Area do quadrado: " . number_format($area, 2) . "\n";
        break;

    case 'retangulo':
        echo "Digite o valor da base: ";
        $base = (float)trim(fgets(STDIN));
        echo "Digite o valor da altura: ";
        $altura = (float)trim(fgets(STDIN));
        $area = areaRetangulo($base, $altura);
        echo "Area do retangulo: " . number_format($area, 2) . "\n";
        break;

    case 'circulo':
        echo "Digite o valor do raio: ";
        $raio = (float)trim(fgets(STDIN));
        $area = areaCirculo($raio);
        echo "Area do circulo: " . number_format($area, 2) . "\n";
        break;

    default:
        echo "Figura geometrica inválida.\n";
        break;
}
