<?php

function insertionSort1($n, $arr) {
    $value = $arr[$n - 1]; 
    $i = $n - 2; 

    // Vamos moviendo elementos hacia la derecha mientras sean mayores que $value
    while ($i >= 0 && $arr[$i] > $value) {
        $arr[$i + 1] = $arr[$i];
        echo implode(" ", $arr) . "\n";
        $i--;
    }

    // Insertar el valor en la posicion correcta
    $arr[$i + 1] = $value;
    echo implode(" ", $arr) . "\n";
}

$n = intval(trim(fgets(STDIN)));
$arr = array_map('intval', explode(' ', trim(fgets(STDIN))));

insertionSort1($n, $arr);