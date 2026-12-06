<?php

$input = file_get_contents(__DIR__ . '/input.txt');
$lines = explode("\n", $input);
$map = [];

$map = array_reduce($lines, function ($carry, $line) {
    $line = (int) trim($line);
    if(!isset($carry[$line])) {
        $carry[$line] = 1;
    }
    $carry[$line]++;
    return $carry;
}, []);

uasort($map, function ($a, $b) {
    return $b - $a;
});

$keys = array_slice(array_keys($map), 0, 3);
echo array_product($keys) . PHP_EOL;