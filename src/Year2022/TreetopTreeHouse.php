<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2022;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class TreetopTreeHouse extends Task
{
    private const array DIRECTIONS = [[-1, 0], [0, 1], [1, 0], [0, -1]];

    public static function run(string $file): void
    {
        $grid   = array_map(
            static fn (string $line): array => array_map(intval(...), str_split(trim($line))),
            File::lines($file),
        );
        $height = count($grid);
        $width  = count($grid[0]);

        $visible = 0;
        $best    = 0;

        foreach ($grid as $y => $row) {
            foreach ($row as $x => $tree) {
                $score     = 1;
                $isVisible = false;

                foreach (self::DIRECTIONS as [$dy, $dx]) {
                    $distance = 0;
                    $ny       = $y + $dy;
                    $nx       = $x + $dx;
                    $blocked  = false;

                    while ($ny >= 0 && $nx >= 0 && $ny < $height && $nx < $width) {
                        $distance++;

                        if ($grid[$ny][$nx] >= $tree) {
                            $blocked = true;

                            break;
                        }

                        $ny += $dy;
                        $nx += $dx;
                    }

                    $isVisible = $isVisible || !$blocked;
                    $score     *= $distance;
                }

                $visible += $isVisible ? 1 : 0;
                $best    = max($best, $score);
            }
        }

        self::result($visible);
        self::result($best);
    }

    public static function day(): int
    {
        return 8;
    }
}
