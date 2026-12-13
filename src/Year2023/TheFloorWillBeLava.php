<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2023;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class TheFloorWillBeLava extends Task
{
    private const array DIRECTIONS = [[-1, 0], [0, 1], [1, 0], [0, -1]];

    public static function day(): int
    {
        return 16;
    }

    protected static function parse(string $file): array
    {
        return array_map(trim(...), File::lines($file));
    }

    protected static function partOne(array $grid): int
    {
        return self::energize($grid, 0, 0, 1);
    }

    protected static function partTwo(array $grid): int
    {
        $height = count($grid);
        $width  = strlen($grid[0]);
        $best   = 0;

        for ($y = 0; $y < $height; $y++) {
            $best = max($best, self::energize($grid, $y, 0, 1), self::energize($grid, $y, $width - 1, 3));
        }

        for ($x = 0; $x < $width; $x++) {
            $best = max($best, self::energize($grid, 0, $x, 2), self::energize($grid, $height - 1, $x, 0));
        }

        return $best;
    }

    private static function energize(array $grid, int $startY, int $startX, int $startDirection): int
    {
        $height  = count($grid);
        $width   = strlen($grid[0]);
        $queue   = [[$startY, $startX, $startDirection]];
        $visited = [];
        $tiles   = [];

        while ($queue !== []) {
            [$y, $x, $direction] = array_pop($queue);

            if ($y < 0 || $x < 0 || $y >= $height || $x >= $width) {
                continue;
            }

            $state = ($y * $width + $x) * 4 + $direction;

            if (isset($visited[$state])) {
                continue;
            }

            $visited[$state]         = true;
            $tiles[$y * $width + $x] = true;

            foreach (self::next($grid[$y][$x], $direction) as $next) {
                [$dy, $dx] = self::DIRECTIONS[$next];

                $queue[] = [$y + $dy, $x + $dx, $next];
            }
        }

        return count($tiles);
    }

    private static function next(string $tile, int $direction): array
    {
        $vertical = $direction % 2 === 0;

        return match (true) {
            $tile === '/' => [[1, 0, 3, 2][$direction]],
            $tile === '\\' => [[3, 2, 1, 0][$direction]],
            $tile === '|' && !$vertical => [0, 2],
            $tile === '-' && $vertical => [1, 3],
            default => [$direction],
        };
    }
}
