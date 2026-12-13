<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2024;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class GuardGallivant extends Task
{
    private const array DIRECTIONS = [[-1, 0], [0, 1], [1, 0], [0, -1]];

    private static array $grid   = [];
    private static int   $height = 0;
    private static int   $width  = 0;
    private static int   $startY = 0;
    private static int   $startX = 0;
    private static array $path   = [];

    public static function run(string $file): void
    {
        self::$grid   = array_map(trim(...), File::lines($file));
        self::$height = count(self::$grid);
        self::$width  = strlen(self::$grid[0]);

        foreach (self::$grid as $y => $row) {
            $x = strpos($row, '^');

            if ($x !== false) {
                self::$startY = $y;
                self::$startX = $x;
            }
        }

        self::countVisitedCells();
        self::countLoopingObstructions();
    }

    public static function day(): int
    {
        return 6;
    }

    private static function countVisitedCells(): void
    {
        self::$path = self::walk(null);

        self::result(count(self::$path));
    }

    private static function countLoopingObstructions(): void
    {
        $count = 0;

        foreach (self::$path as $cell => $_) {
            if ($cell !== self::$startY * self::$width + self::$startX && self::walk($cell) === null) {
                $count++;
            }
        }

        self::result($count);
    }

    private static function walk(?int $obstruction): ?array
    {
        $y       = self::$startY;
        $x       = self::$startX;
        $d       = 0;
        $visited = [$y * self::$width + $x => true];
        $states  = [];

        while (true) {
            [$dy, $dx] = self::DIRECTIONS[$d];

            $ny = $y + $dy;
            $nx = $x + $dx;

            if ($ny < 0 || $nx < 0 || $ny >= self::$height || $nx >= self::$width) {
                return $visited;
            }

            $cell = $ny * self::$width + $nx;

            if (self::$grid[$ny][$nx] === '#' || $cell === $obstruction) {
                $state = ($y * self::$width + $x) * 4 + $d;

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
