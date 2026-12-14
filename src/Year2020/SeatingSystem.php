<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2020;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class SeatingSystem extends Task
{
    private const array DIRECTIONS = [[-1, -1], [-1, 0], [-1, 1], [0, -1], [0, 1], [1, -1], [1, 0], [1, 1]];

    private const int ADJACENT_TOLERANCE = 4;
    private const int VISIBLE_TOLERANCE  = 5;

    public static function day(): int
    {
        return 11;
    }

    protected static function parse(string $file): array
    {
        return array_map(trim(...), File::lines($file));
    }

    protected static function partOne(array $layout): int
    {
        return self::settle($layout, false, self::ADJACENT_TOLERANCE);
    }

    protected static function partTwo(array $layout): int
    {
        return self::settle($layout, true, self::VISIBLE_TOLERANCE);
    }

    private static function settle(array $layout, bool $sightLines, int $tolerance): int
    {
        $neighbours = self::neighbours($layout, $sightLines);
        $occupied   = array_fill_keys(array_keys($neighbours), false);

        do {
            $next = [];

            foreach ($neighbours as $seat => $adjacent) {
                $count = count(array_filter($adjacent, static fn (int $other): bool => $occupied[$other]));

                $next[$seat] = $occupied[$seat] ? $count < $tolerance : $count === 0;
            }

            $changed  = $next !== $occupied;
            $occupied = $next;
        } while ($changed);

        return count(array_filter($occupied));
    }

    private static function neighbours(array $layout, bool $sightLines): array
    {
        $height     = count($layout);
        $width      = strlen($layout[0]);
        $neighbours = [];

        foreach ($layout as $y => $row) {
            foreach (str_split($row) as $x => $char) {
                if ($char !== 'L') {
                    continue;
                }

                $neighbours[$y * $width + $x] = [];

                foreach (self::DIRECTIONS as [$dy, $dx]) {
                    $ny = $y + $dy;
                    $nx = $x + $dx;

                    while ($sightLines && $ny >= 0 && $nx >= 0 && $ny < $height && $nx < $width && $layout[$ny][$nx] === '.') {
                        $ny += $dy;
                        $nx += $dx;
                    }

                    if ($ny >= 0 && $nx >= 0 && $ny < $height && $nx < $width && $layout[$ny][$nx] === 'L') {
                        $neighbours[$y * $width + $x][] = $ny * $width + $nx;
                    }
                }
            }
        }

        return $neighbours;
    }
}
