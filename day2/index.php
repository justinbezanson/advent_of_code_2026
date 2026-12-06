<?php

$distance = 0;
$current = 'r';
$waypoints = 'roygbv';
$wlen = strlen($waypoints);
$program = trim(file_get_contents(__DIR__ . '/input.txt'));

for($i = 0; $i < strlen($program); $i++) {
    $instruction = $program[$i];
    
    if($instruction === $current) {
        $distance += $wlen;
        continue;
    }

    $currentIndex = strpos($waypoints, $current);
    while($current !== $instruction) {
        $currentIndex++;
        if($currentIndex >= $wlen) {
            $currentIndex = 0;
        }
        $current = $waypoints[$currentIndex];
        $distance++;
    }
}

echo $distance . PHP_EOL;