<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2021;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class TrickShot extends Task
{
    public static function day(): int
    {
        return 17;
    }

    protected static function parse(string $file): array
    {
        preg_match_all('/-?\d+/', File::contents($file), $matches);

        return array_map(intval(...), $matches[0]);
    }

    protected static function partOne(array $target): int
    {
        return self::launch($target)[0];
    }

    protected static function partTwo(array $target): int
    {
        return self::launch($target)[1];
    }

    private static function launch(array $target): array
    {
        [$minX, $maxX, $minY, $maxY] = $target;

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
                    $x    += $vx;
                    $y    += $vy;
                    $vx   = max(0, $vx - 1);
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

        return [$highest, $hits];
    }
}
