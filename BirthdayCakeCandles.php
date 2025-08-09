<?php

function birthdayCakeCandles($candleHeights) {

    $maxHeight = max($candleHeights);
    $count = 0;
    foreach ($candleHeights as $height) {
        if ($height === $maxHeight) {
            $count++;
        }
    }
    return $count;
}
$stdin = fopen("php://stdin", "r");
$n = intval(fgets($stdin));
$candleHeights = array_map('intval', explode(' ', fgets($stdin)));

echo birthdayCakeCandles($candleHeights) . "\n";