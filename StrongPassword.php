<?php

function minimumNumber($n, $password) {
    $numbers = "0123456789";
    $lower_case = "abcdefghijklmnopqrstuvwxyz";
    $upper_case = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
    $special_characters = "!@#$%^&*()-+";

    $missingTypes = 0;

    // Verificar si falta un numero
    if (!preg_match('/[0-9]/', $password)) {
        $missingTypes++;
    }
    // Verificar si falta una letra minuscula
    if (!preg_match('/[a-z]/', $password)) {
        $missingTypes++;
    }
    // Verificar si falta una letra mayuscula
    if (!preg_match('/[A-Z]/', $password)) {
        $missingTypes++;
    }
    // Verificar si falta un caracter especial
    if (!preg_match('/[!@#$%^&*()\-\+]/', $password)) {
        $missingTypes++;
    }

    // Si la longitud es menor a 6, hay que agregar lo que falte hasta llegar a 6
    return max($missingTypes, 6 - $n);
}

$n = intval(trim(fgets(STDIN)));
$password = trim(fgets(STDIN));

echo minimumNumber($n, $password) . "\n";