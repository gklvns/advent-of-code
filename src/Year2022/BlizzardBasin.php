<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2022;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Math;
use Gklvns\AdventOfCode\Task;

final class BlizzardBasin extends Task
{
    private const array MOVES = [[0, 0], [-1, 0], [1, 0], [0, -1], [0, 1]];

    private static array $grid      = [];
    private static array $blizzards = [];
    private static int   $width     = 0;
    private static int   $height    = 0;

    public static function run(string $file): void
    {
        self::$grid   = array_map(trim(...), File::lines($file));
        self::$height = count(self::$grid) - 2;
        self::$width  = strlen(self::$grid[0]) - 2;

        self::$blizzards = ['>' => [], '<' => [], 'v' => [], '^' => []];

        foreach (self::$grid as $y => $row) {
            foreach (str_split($row) as $x => $char) {
                if (isset(self::$blizzards[$char])) {
                    self::$blizzards[$char][$char === '>' || $char === '<' ? $y : $x][$char === '>' || $char === '<' ? $x : $y] = true;
                }
            }
        }

        $start = [0, strpos(self::$grid[0], '.')];
        $end   = [self::$height + 1, strpos(self::$grid[self::$height + 1], '.')];

        $time = self::travel($start, $end, 0);

        self::result($time);

        $time = self::travel($end, $start, $time);
        $time = self::travel($start, $end, $time);

        self::result($time);
    }

    public static function day(): int
    {
        return 24;
    }

    private static function travel(array $from, array $to, int $time): int
    {
        $positions = [$from[0] * 1000 + $from[1] => $from];

        while (!isset($positions[$to[0] * 1000 + $to[1]])) {
            $time++;

            $next = [];

            foreach ($positions as [$y, $x]) {
                foreach (self::MOVES as [$dy, $dx]) {
                    $ny = $y + $dy;
                    $nx = $x + $dx;

                    if (self::isOpen($ny, $nx, $time)) {
                        $next[$ny * 1000 + $nx] = [$ny, $nx];
                    }
                }
            }

            $positions = $next;
        }

        return $time;
    }

    private static function isOpen(int $y, int $x, int $time): bool
    {
        if ($y < 0 || $y > self::$height + 1 || $x < 0 || $x > self::$width + 1 || self::$grid[$y][$x] === '#') {
            return false;
        }

        if ($y === 0 || $y === self::$height + 1) {
            return true;
        }

        return !isset(self::$blizzards['>'][$y][Math::mod($x - 1 - $time, self::$width) + 1])
            && !isset(self::$blizzards['<'][$y][Math::mod($x - 1 + $time, self::$width) + 1])
            && !isset(self::$blizzards['v'][$x][Math::mod($y - 1 - $time, self::$height) + 1])
            && !isset(self::$blizzards['^'][$x][Math::mod($y - 1 + $time, self::$height) + 1]);
    }
}
