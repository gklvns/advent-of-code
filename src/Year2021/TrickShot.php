<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2021;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class TrickShot extends Task
{
    public static function run(string $file): void
    {
        preg_match_all('/-?\d+/', File::contents($file), $matches);

        [$minX, $maxX, $minY, $maxY] = array_map(intval(...), $matches[0]);

        $highest = PHP_INT_MIN;
        $hits    = 0;

        for ($startX = 0; $startX <= $maxX; $startX++) {
            for ($startY = $minY; $startY <= -$minY; $startY++) {
                $x    = 0;
                $y    = 0;
                $vx   = $startX;
                $vy   = $startY;
                $peak = 0;

                while ($x <= $maxX && $y >= $minY) {
                    $x  += $vx;
                    $y  += $vy;
                    $vx = max(0, $vx - 1);
                    $vy--;
                    $peak = max($peak, $y);

                    if ($x >= $minX && $x <= $maxX && $y >= $minY && $y <= $maxY) {
                        $hits++;
                        $highest = max($highest, $peak);

                        break;
                    }
                }
            }
        }

        self::result($highest);
        self::result($hits);
    }

    public static function day(): int
    {
        return 17;
    }
}
