<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2024;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class GuardGallivant extends Task
{
    private const array DIRECTIONS = [[-1, 0], [0, 1], [1, 0], [0, -1]];

    public static function day(): int
    {
        return 6;
    }

    /**
     * @return array{grid: string[], height: int, width: int, start: array{int, int}}
     */
    protected static function parse(string $file): array
    {
        $grid  = array_map(trim(...), File::lines($file));
        $start = [0, 0];

        foreach ($grid as $y => $row) {
            $x = strpos($row, '^');

            if ($x !== false) {
                $start = [$y, $x];
            }
        }

        return ['grid' => $grid, 'height' => count($grid), 'width' => strlen($grid[0]), 'start' => $start];
    }

    /**
     * @param array{grid: string[], height: int, width: int, start: array{int, int}} $map
     */
    protected static function partOne(array $map): int
    {
        return count(self::walk($map, null));
    }

    /**
     * @param array{grid: string[], height: int, width: int, start: array{int, int}} $map
     */
    protected static function partTwo(array $map): int
    {
        $startCell = $map['start'][0] * $map['width'] + $map['start'][1];
        $count     = 0;

        foreach (self::walk($map, null) as $cell => $_) {
            if ($cell !== $startCell && self::walk($map, $cell) === null) {
                $count++;
            }
        }

        return $count;
    }

    /**
     * @param array{grid: string[], height: int, width: int, start: array{int, int}} $map
     *
     * @return array<int, true>|null Visited cells, or null when the guard loops.
     */
    private static function walk(array $map, ?int $obstruction): ?array
    {
        ['grid' => $grid, 'height' => $height, 'width' => $width, 'start' => [$y, $x]] = $map;

        $d       = 0;
        $visited = [$y * $width + $x => true];
        $states  = [];

        while (true) {
            [$dy, $dx] = self::DIRECTIONS[$d];

            $ny = $y + $dy;
            $nx = $x + $dx;

            if ($ny < 0 || $nx < 0 || $ny >= $height || $nx >= $width) {
                return $visited;
            }

            $cell = $ny * $width + $nx;

            if ($grid[$ny][$nx] === '#' || $cell === $obstruction) {
                $state = ($y * $width + $x) * 4 + $d;

                if (isset($states[$state])) {
                    return null;
                }

                $states[$state] = true;
                $d              = ($d + 1) % 4;

                continue;
            }

            $y              = $ny;
            $x              = $nx;
            $visited[$cell] = true;
        }
    }
}
