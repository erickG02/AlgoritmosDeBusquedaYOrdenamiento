<?php

function marsExploration($s) {
    $expected = str_repeat("SOS", strlen($s) / 3); // Generar el mensaje esperado
    $changes = 0;

    for ($i = 0; $i < strlen($s); $i++) {
        if ($s[$i] !== $expected[$i]) {
            $changes++;
        }
    }

    return $changes;
}

$s = trim(fgets(STDIN));
echo marsExploration($s) . "\n";
