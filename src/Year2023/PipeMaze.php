<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2023;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class PipeMaze extends Task
{
    private const array STEPS = ['N' => [-1, 0], 'E' => [0, 1], 'S' => [1, 0], 'W' => [0, -1]];

    private const array OPPOSITE = ['N' => 'S', 'E' => 'W', 'S' => 'N', 'W' => 'E'];

    private const array PIPES = [
        '|' => ['N', 'S'],
        '-' => ['E', 'W'],
        'L' => ['N', 'E'],
        'J' => ['N', 'W'],
        '7' => ['S', 'W'],
        'F' => ['S', 'E'],
    ];

    public static function day(): int
    {
        return 10;
    }

    protected static function parse(string $file): array
    {
        return array_map(trim(...), File::lines($file));
    }

    protected static function partOne(array $grid): int
    {
        return intdiv(self::traverse($grid)[0], 2);
    }

    protected static function partTwo(array $grid): int
    {
        [$length, $area] = self::traverse($grid);

        return intdiv(abs($area) - $length, 2) + 1;
    }

    private static function traverse(array $grid): array
    {
        foreach ($grid as $y => $row) {
            if (($x = strpos($row, 'S')) !== false) {
                break;
            }
        }

        $direction = null;

        foreach (self::STEPS as $name => [$dy, $dx]) {
            $pipe = $grid[$y + $dy][$x + $dx] ?? null;

            if ($pipe !== null && in_array(self::OPPOSITE[$name], self::PIPES[$pipe] ?? [], true)) {
                $direction = $name;

                break;
            }
        }

        $length = 0;
        $area   = 0;

        do {
            [$dy, $dx] = self::STEPS[$direction];

            $nextY = $y + $dy;
            $nextX = $x + $dx;

            $area += $x * $nextY - $nextX * $y;
            $length++;

            $y = $nextY;
            $x = $nextX;

            $pipe      = $grid[$y][$x];
            $direction = $pipe === 'S'
                ? $direction
                : current(
                    array_diff(self::PIPES[$pipe], [self::OPPOSITE[$direction]]),
                );
        } while ($pipe !== 'S');

        return [$length, $area];
    }
}
