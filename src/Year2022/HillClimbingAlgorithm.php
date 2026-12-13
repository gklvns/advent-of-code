<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2022;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class HillClimbingAlgorithm extends Task
{
    private const array DIRECTIONS = [[-1, 0], [0, 1], [1, 0], [0, -1]];

    public static function day(): int
    {
        return 12;
    }

    protected static function parse(string $file): array
    {
        $heights = [];
        $start   = null;
        $end     = null;

        foreach (File::lines($file) as $y => $line) {
            foreach (str_split(trim($line)) as $x => $char) {
                $heights[$y][$x] = ord(
                    match ($char) {
                        'S' => 'a',
                        'E' => 'z',
                        default => $char,
                    },
                );

                if ($char === 'S') {
                    $start = [$y, $x];
                }

                if ($char === 'E') {
                    $end = [$y, $x];
                }
            }
        }

        return [$heights, $start, $end];
    }

    protected static function partOne(array $map): int
    {
        return self::descend($map)[0];
    }

    protected static function partTwo(array $map): int
    {
        return self::descend($map)[1];
    }

    private static function descend(array $map): array
    {
        [$heights, $start, $end] = $map;

        $distances = [$end[0] . ',' . $end[1] => 0];
        $queue     = [$end];
        $nearest   = null;

        for ($i = 0; $i < count($queue); $i++) {
            [$y, $x] = $queue[$i];

            $distance = $distances["$y,$x"];

            if ($nearest === null && $heights[$y][$x] === ord('a')) {
                $nearest = $distance;
            }

            foreach (self::DIRECTIONS as [$dy, $dx]) {
                $ny = $y + $dy;
                $nx = $x + $dx;

                if (!isset($heights[$ny][$nx]) || isset($distances["$ny,$nx"]) || $heights[$y][$x] - $heights[$ny][$nx] > 1) {
                    continue;
                }

                $distances["$ny,$nx"] = $distance + 1;
                $queue[]              = [$ny, $nx];
            }
        }

        return [$distances[$start[0] . ',' . $start[1]], $nearest];
    }
}
