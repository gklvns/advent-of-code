<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2024;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class HoofIt extends Task
{
    private const array DIRECTIONS = [[-1, 0], [0, 1], [1, 0], [0, -1]];

    public static function day(): int
    {
        return 10;
    }

    protected static function parse(string $file): array
    {
        return array_map(
            static fn (string $line): array => array_map(intval(...), str_split(trim($line))),
            File::lines($file),
        );
    }

    protected static function partOne(array $grid): int
    {
        return array_sum(array_map(static fn (array $peaks): int => count(array_unique($peaks)), self::trails($grid)));
    }

    protected static function partTwo(array $grid): int
    {
        return array_sum(array_map(count(...), self::trails($grid)));
    }

    private static function trails(array $grid): array
    {
        $trails = [];

        foreach ($grid as $y => $row) {
            foreach ($row as $x => $height) {
                if ($height === 0) {
                    $trails[] = self::climb($grid, $y, $x);
                }
            }
        }

        return $trails;
    }

    private static function climb(array $grid, int $y, int $x): array
    {
        $height = $grid[$y][$x];

        if ($height === 9) {
            return [$y * 1000 + $x];
        }

        $peaks = [];

        foreach (self::DIRECTIONS as [$dy, $dx]) {
            if (($grid[$y + $dy][$x + $dx] ?? null) === $height + 1) {
                $peaks = [...$peaks, ...self::climb($grid, $y + $dy, $x + $dx)];
            }
        }

        return $peaks;
    }
}
