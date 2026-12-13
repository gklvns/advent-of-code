<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2021;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class SmokeBasin extends Task
{
    private const array DIRECTIONS = [[-1, 0], [0, 1], [1, 0], [0, -1]];

    private const int RIDGE   = 9;
    private const int LARGEST = 3;

    public static function run(string $file): void
    {
        $grid = array_map(
            static fn (string $line): array => array_map(intval(...), str_split(trim($line))),
            File::lines($file),
        );

        $risk   = 0;
        $basins = [];
        $seen   = [];

        foreach ($grid as $y => $row) {
            foreach ($row as $x => $height) {
                $isLow = true;

                foreach (self::DIRECTIONS as [$dy, $dx]) {
                    $isLow = $isLow && $height < ($grid[$y + $dy][$x + $dx] ?? PHP_INT_MAX);
                }

                $risk += $isLow ? $height + 1 : 0;

                if ($height === self::RIDGE || isset($seen["$y,$x"])) {
                    continue;
                }

                $seen["$y,$x"] = true;
                $queue         = [[$y, $x]];

                for ($i = 0; $i < count($queue); $i++) {
                    foreach (self::DIRECTIONS as [$dy, $dx]) {
                        $ny = $queue[$i][0] + $dy;
                        $nx = $queue[$i][1] + $dx;

                        if (($grid[$ny][$nx] ?? self::RIDGE) !== self::RIDGE && !isset($seen["$ny,$nx"])) {
                            $seen["$ny,$nx"] = true;
                            $queue[]         = [$ny, $nx];
                        }
                    }
                }

                $basins[] = count($queue);
            }
        }

        rsort($basins);

        self::result($risk);
        self::result(array_product(array_slice($basins, 0, self::LARGEST)));
    }

    public static function day(): int
    {
        return 9;
    }
}
