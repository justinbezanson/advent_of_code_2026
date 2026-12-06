<?php

$input = file_get_contents(__DIR__ . '/input.txt');
$lines = explode("\n", $input);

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

$p1 = array_slice(array_keys($map), 0, 3);
$p2 = array_slice(array_keys($map), -3);
echo array_product($p1) . PHP_EOL; //part 1
echo array_product($p2) . PHP_EOL; //part 2