<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2024;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class WarehouseWoes extends Task
{
    private const array MOVES = ['^' => [-1, 0], '>' => [0, 1], 'v' => [1, 0], '<' => [0, -1]];

    private const array WIDENED = ['#' => '##', 'O' => '[]', '.' => '..', '@' => '@.'];

    public static function day(): int
    {
        return 15;
    }

    protected static function parse(string $file): array
    {
        [$map, $moves] = preg_split('/\R\R/', trim(File::contents($file)));

        return [array_map(trim(...), explode("\n", $map)), preg_replace('/\s+/', '', $moves)];
    }

    protected static function partOne(array $warehouse): int
    {
        [$map, $moves] = $warehouse;

        return self::sumCoordinates($map, $moves);
    }

    protected static function partTwo(array $warehouse): int
    {
        [$map, $moves] = $warehouse;

        return self::sumCoordinates(
            array_map(
                static fn (string $row): string => implode(
                    '',
                    array_map(static fn (string $c): string => self::WIDENED[$c], str_split($row)),
                ),
                $map,
            ),
            $moves,
        );
    }

    private static function sumCoordinates(array $rows, string $moves): int
    {
        $grid = array_map(str_split(...), $rows);

        foreach ($grid as $y => $row) {
            $x = array_search('@', $row, true);

            if ($x !== false) {
                break;
            }
        }

        foreach (str_split($moves) as $move) {
            [$dy, $dx] = self::MOVES[$move];

            $cells = self::pushedCells($grid, $y, $x, $dy, $dx);

            if ($cells === null) {
                continue;
            }

            $chars = [];

            foreach ($cells as [$cy, $cx]) {
                $chars[] = $grid[$cy][$cx];
            }

            foreach ($cells as [$cy, $cx]) {
                $grid[$cy][$cx] = '.';
            }

            foreach ($cells as $i => [$cy, $cx]) {
                $grid[$cy + $dy][$cx + $dx] = $chars[$i];
            }

            $y += $dy;
            $x += $dx;
        }

        $sum = 0;

        foreach ($grid as $cy => $row) {
            foreach ($row as $cx => $char) {
                if ($char === 'O' || $char === '[') {
                    $sum += 100 * $cy + $cx;
                }
            }
        }

        return $sum;
    }

    private static function pushedCells(array $grid, int $y, int $x, int $dy, int $dx): ?array
    {
        $cells = [[$y, $x]];
        $seen  = [$y * 1000 + $x => true];

        for ($i = 0; $i < count($cells); $i++) {
            $ny   = $cells[$i][0] + $dy;
            $nx   = $cells[$i][1] + $dx;
            $char = $grid[$ny][$nx];

            if ($char === '#') {
                return null;
            }

            $targets = match ($char) {
                'O' => [[$ny, $nx]],
                '[' => [[$ny, $nx], [$ny, $nx + 1]],
                ']' => [[$ny, $nx], [$ny, $nx - 1]],
                default => [],
            };

            foreach ($targets as [$ty, $tx]) {
                if (!isset($seen[$ty * 1000 + $tx])) {
                    $seen[$ty * 1000 + $tx] = true;
                    $cells[]                = [$ty, $tx];
                }
            }
        }

        return $cells;
    }
}
