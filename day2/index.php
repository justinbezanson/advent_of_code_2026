<?php

class Problem {
    private $waypoints = 'roygbv';
    private $wlen;
    private $program;

    public function __construct() {
        $this->wlen = strlen($this->waypoints);
        $this->program = trim(file_get_contents(__DIR__ . '/input.txt'));
    }

    public function part1() {
        $current = 'r';
        $distance = 0;

        for($i = 0; $i < strlen($this->program); $i++) {
            $instruction = $this->program[$i];
            
            if($instruction === $current) {
                $distance += $this->wlen;
                continue;
            }

            $currentIndex = strpos($this->waypoints, $current);
            while($current !== $instruction) {
                $currentIndex++;
                if($currentIndex >= $this->wlen) {
                    $currentIndex = 0;
                }
                $current = $this->waypoints[$currentIndex];
                $distance++;
            }
        }

        return $distance;
    }

    public function part2() {
        $counts = ['r' => 0, 'v' => 0, 'b' => 0, 'g' => 0, 'y' => 0, 'o' => 0];

        for ($i = 0; $i < strlen($this->program); $i++) {
            $letter = $this->program[$i];
            $counts[$letter]++;
        }

        $grouped = '';
        foreach ($counts as $color => $count) {
            $grouped .= str_repeat($color, $count);
        }

        $distance = 0;
        $current = 'r';
        for ($i = 0; $i < strlen($grouped); $i++) {
            $next = $grouped[$i];
            $distance += $this->getDistance($current, $next);
            $current = $next;
        }

        return $distance;
    }

    private function getDistance($from, $to) {
        $fromIndex = strpos($this->waypoints, $from);
        $toIndex = strpos($this->waypoints, $to);

        if ($fromIndex === false || $toIndex === false) {
            throw new InvalidArgumentException('Invalid color provided.');
        }

        if($to === $from) {
            return $this->wlen;
        }

        if ($fromIndex <= $toIndex) {
            return $toIndex - $fromIndex;
        } else {
            return ($this->wlen - $fromIndex) + $toIndex;
        }
    }
}

$problem = new Problem();

echo PHP_EOL . 'PART 1: ' . $problem->part1() . ', PART 2: ' . $problem->part2() . PHP_EOL;