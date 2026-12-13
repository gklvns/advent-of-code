<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2023;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class TheFloorWillBeLava extends Task
{
    private const array DIRECTIONS = [[-1, 0], [0, 1], [1, 0], [0, -1]];

    private static array $grid = [];

    public static function run(string $file): void
    {
        self::$grid = array_map(trim(...), File::lines($file));

        $height = count(self::$grid);
        $width  = strlen(self::$grid[0]);

        self::result(self::energize(0, 0, 1));

        $best = 0;

        for ($y = 0; $y < $height; $y++) {
            $best = max($best, self::energize($y, 0, 1), self::energize($y, $width - 1, 3));
        }

        for ($x = 0; $x < $width; $x++) {
            $best = max($best, self::energize(0, $x, 2), self::energize($height - 1, $x, 0));
        }

        self::result($best);
    }

    public static function day(): int
    {
        return 16;
    }

    private static function energize(int $startY, int $startX, int $startDirection): int
    {
        $height  = count(self::$grid);
        $width   = strlen(self::$grid[0]);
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

            foreach (self::next(self::$grid[$y][$x], $direction) as $next) {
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
