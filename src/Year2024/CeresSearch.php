<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2024;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class CeresSearch extends Task
{
    private const string WORD = 'XMAS';

    private const array DIRECTIONS = [
        [-1, -1],
        [-1, 0],
        [-1, 1],
        [0, -1],
        [0, 1],
        [1, -1],
        [1, 0],
        [1, 1],
    ];

    public static function day(): int
    {
        return 4;
    }

    protected static function parse(string $file): array
    {
        return File::lines($file);
    }

    protected static function partOne(array $grid): int
    {
        $count = 0;

        foreach ($grid as $y => $row) {
            foreach (str_split($row) as $x => $char) {
                if ($char !== self::WORD[0]) {
                    continue;
                }

                foreach (self::DIRECTIONS as [$dy, $dx]) {
                    $count += self::spells($grid, $y, $x, $dy, $dx) ? 1 : 0;
                }
            }
        }

        return $count;
    }

    protected static function partTwo(array $grid): int
    {
        $count = 0;

        foreach ($grid as $y => $row) {
            foreach (str_split($row) as $x => $char) {
                if ($char === 'A' && self::isCross($grid, $y, $x)) {
                    $count++;
                }
            }
        }

        return $count;
    }

    private static function spells(array $grid, int $y, int $x, int $dy, int $dx): bool
    {
        for ($i = 1, $length = strlen(self::WORD); $i < $length; $i++) {
            if (self::at($grid, $y + $i * $dy, $x + $i * $dx) !== self::WORD[$i]) {
                return false;
            }
        }

        return true;
    }

    private static function isCross(array $grid, int $y, int $x): bool
    {
        $diagonals = [
            self::at($grid, $y - 1, $x - 1) . self::at($grid, $y + 1, $x + 1),
            self::at($grid, $y - 1, $x + 1) . self::at($grid, $y + 1, $x - 1),
        ];

        return array_all($diagonals, static fn (string $pair): bool => $pair === 'MS' || $pair === 'SM');
    }

    private static function at(array $grid, int $y, int $x): string
    {
        return $y < 0 || $x < 0 ? '' : $grid[$y][$x] ?? '';
    }
}
