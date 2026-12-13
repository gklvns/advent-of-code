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

    private static array $grid = [];

    public static function run(string $file): void
    {
        self::$grid = File::lines($file);

        self::countWords();
        self::countCrosses();
    }

    public static function day(): int
    {
        return 4;
    }

    private static function countWords(): void
    {
        $count = 0;

        foreach (self::$grid as $y => $row) {
            foreach (str_split($row) as $x => $char) {
                if ($char !== self::WORD[0]) {
                    continue;
                }

                foreach (self::DIRECTIONS as [$dy, $dx]) {
                    $count += self::spells($y, $x, $dy, $dx) ? 1 : 0;
                }
            }
        }

        self::result($count);
    }

    private static function spells(int $y, int $x, int $dy, int $dx): bool
    {
        for ($i = 1, $length = strlen(self::WORD); $i < $length; $i++) {
            if (self::at($y + $i * $dy, $x + $i * $dx) !== self::WORD[$i]) {
                return false;
            }
        }

        return true;
    }

    private static function countCrosses(): void
    {
        $count = 0;

        foreach (self::$grid as $y => $row) {
            foreach (str_split($row) as $x => $char) {
                if ($char === 'A' && self::isCross($y, $x)) {
                    $count++;
                }
            }
        }

        self::result($count);
    }

    private static function isCross(int $y, int $x): bool
    {
        $diagonals = [
            self::at($y - 1, $x - 1) . self::at($y + 1, $x + 1),
            self::at($y - 1, $x + 1) . self::at($y + 1, $x - 1),
        ];

        return array_all($diagonals, static fn (string $pair): bool => $pair === 'MS' || $pair === 'SM');
    }

    private static function at(int $y, int $x): string
    {
        return $y < 0 || $x < 0 ? '' : self::$grid[$y][$x] ?? '';
    }
}
