<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2022;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Math;
use Gklvns\AdventOfCode\Task;

final class BlizzardBasin extends Task
{
    private const array MOVES = [[0, 0], [-1, 0], [1, 0], [0, -1], [0, 1]];

    public static function day(): int
    {
        return 24;
    }

    protected static function parse(string $file): array
    {
        $grid   = array_map(trim(...), File::lines($file));
        $height = count($grid) - 2;
        $width  = strlen($grid[0]) - 2;

        $blizzards = ['>' => [], '<' => [], 'v' => [], '^' => []];

        foreach ($grid as $y => $row) {
            foreach (str_split($row) as $x => $char) {
                if (isset($blizzards[$char])) {
                    $blizzards[$char][$char === '>' || $char === '<' ? $y : $x][$char === '>' || $char === '<' ? $x : $y] = true;
                }
            }
        }

        return [
            'grid' => $grid,
            'blizzards' => $blizzards,
            'width' => $width,
            'height' => $height,
            'start' => [0, strpos($grid[0], '.')],
            'end' => [$height + 1, strpos($grid[$height + 1], '.')],
        ];
    }

    protected static function partOne(array $valley): int
    {
        return self::travel($valley, $valley['start'], $valley['end'], 0);
    }

    protected static function partTwo(array $valley): int
    {
        $time = self::travel($valley, $valley['start'], $valley['end'], 0);
        $time = self::travel($valley, $valley['end'], $valley['start'], $time);

        return self::travel($valley, $valley['start'], $valley['end'], $time);
    }

    private static function travel(array $valley, array $from, array $to, int $time): int
    {
        $positions = [$from[0] * 1000 + $from[1] => $from];

        while (!isset($positions[$to[0] * 1000 + $to[1]])) {
            $time++;

            $next = [];

            foreach ($positions as [$y, $x]) {
                foreach (self::MOVES as [$dy, $dx]) {
                    $ny = $y + $dy;
                    $nx = $x + $dx;

                    if (self::isOpen($valley, $ny, $nx, $time)) {
                        $next[$ny * 1000 + $nx] = [$ny, $nx];
                    }
                }
            }

            $positions = $next;
        }

        return $time;
    }

    private static function isOpen(array $valley, int $y, int $x, int $time): bool
    {
        ['grid' => $grid, 'blizzards' => $blizzards, 'width' => $width, 'height' => $height] = $valley;

        if ($y < 0 || $y > $height + 1 || $x < 0 || $x > $width + 1 || $grid[$y][$x] === '#') {
            return false;
        }

        if ($y === 0 || $y === $height + 1) {
            return true;
        }

        return !isset($blizzards['>'][$y][Math::mod($x - 1 - $time, $width) + 1])
            && !isset($blizzards['<'][$y][Math::mod($x - 1 + $time, $width) + 1])
            && !isset($blizzards['v'][$x][Math::mod($y - 1 - $time, $height) + 1])
            && !isset($blizzards['^'][$x][Math::mod($y - 1 + $time, $height) + 1]);
    }
}
