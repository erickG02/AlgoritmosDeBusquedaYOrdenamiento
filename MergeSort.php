<?php

function mergeSort($arr) {

    if (count($arr) <= 1) {
        return $arr;
    }

    // Dividir el arreglo en dos mitades
    $middle = intdiv(count($arr), 2);
    $left = array_slice($arr, 0, $middle);
    $right = array_slice($arr, $middle);

    // Ordenar cada mitad recursivamente
    $left = mergeSort($left);
    $right = mergeSort($right);

    // Combinar las mitades ordenadas
    return merge($left, $right);
}

function merge($left, $right) {
    $result = [];

    while (count($left) > 0 && count($right) > 0) {
        if ($left[0] <= $right[0]) {
            $result[] = array_shift($left);
        } else {
            $result[] = array_shift($right);
        }
    }

    // Agregar los elementos restantes
    return array_merge($result, $left, $right);
}

$numeros = [38, 27, 43, 3, 9, 82, 10];
$ordenado = mergeSort($numeros);

echo "Arreglo ordenado: " . implode(", ", $ordenado) . "\n";
