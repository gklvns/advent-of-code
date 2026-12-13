<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2023;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class ParabolicReflectorDish extends Task
{
    private const int CYCLES = 1000000000;

    public static function day(): int
    {
        return 14;
    }

    protected static function parse(string $file): array
    {
        return array_map(trim(...), File::lines($file));
    }

    protected static function partOne(array $grid): int
    {
        return self::load(self::tilt($grid));
    }

    protected static function partTwo(array $grid): int
    {
        $seen = [];

        for ($cycle = 0; $cycle < self::CYCLES; $cycle++) {
            $key = implode("\n", $grid);

            if (isset($seen[$key])) {
                $remaining = (self::CYCLES - $cycle) % ($cycle - $seen[$key]);

                for ($i = 0; $i < $remaining; $i++) {
                    $grid = self::spin($grid);
                }

                break;
            }

            $seen[$key] = $cycle;
            $grid       = self::spin($grid);
        }

        return self::load($grid);
    }

    private static function spin(array $grid): array
    {
        for ($i = 0; $i < 4; $i++) {
            $grid = self::rotate(self::tilt($grid));
        }

        return $grid;
    }

    private static function tilt(array $grid): array
    {
        return self::transpose(
            array_map(
                static fn (string $column): string => implode(
                    '#',
                    array_map(
                        static fn (string $segment): string => str_repeat(
                            'O',
                            substr_count($segment, 'O'),
                        ) . str_repeat('.', substr_count($segment, '.')),
                        explode('#', $column),
                    ),
                ),
                self::transpose($grid),
            ),
        );
    }

    private static function rotate(array $grid): array
    {
        return self::transpose(array_reverse($grid));
    }

    private static function transpose(array $grid): array
    {
        return array_map(
            static fn (string ...$column): string => implode('', $column),
            ...array_map(str_split(...), $grid),
        );
    }

    private static function load(array $grid): int
    {
        $load   = 0;
        $height = count($grid);

        foreach ($grid as $y => $row) {
            $load += substr_count($row, 'O') * ($height - $y);
        }

        return $load;
    }
}
