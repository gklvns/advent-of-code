<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2024;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class RaceCondition extends Task
{
    private const array DIRECTIONS = [[-1, 0], [0, 1], [1, 0], [0, -1]];

    private const int SHORT_CHEAT = 2;
    private const int LONG_CHEAT  = 20;

    private const int EXAMPLE_WIDTH = 15;

    private const array EXAMPLE_SAVINGS = [self::SHORT_CHEAT => 20, self::LONG_CHEAT => 50];
    private const array INPUT_SAVINGS   = [self::SHORT_CHEAT => 100, self::LONG_CHEAT => 100];

    private static array $distances = [];
    private static int   $width     = 0;

    public static function run(string $file): void
    {
        $grid = array_map(trim(...), File::lines($file));

        self::$width = strlen($grid[0]);

        foreach ($grid as $y => $row) {
            if (($x = strpos($row, 'S')) !== false) {
                $y0 = $y;
                $x0 = $x;
            }
        }

        self::$distances = [$y0 * self::$width + $x0 => 0];

        for ($y = $y0, $x = $x0, $steps = 0, $moved = true; $moved;) {
            $moved = false;

            foreach (self::DIRECTIONS as [$dy, $dx]) {
                $cell = ($y + $dy) * self::$width + $x + $dx;

                if ($grid[$y + $dy][$x + $dx] !== '#' && !isset(self::$distances[$cell])) {
                    self::$distances[$cell] = ++$steps;

                    $y += $dy;
                    $x += $dx;
                    $moved = true;

                    break;
                }
            }
        }

        $savings = self::$width === self::EXAMPLE_WIDTH ? self::EXAMPLE_SAVINGS : self::INPUT_SAVINGS;

        self::countCheats(self::SHORT_CHEAT, $savings[self::SHORT_CHEAT]);
        self::countCheats(self::LONG_CHEAT, $savings[self::LONG_CHEAT]);
    }

    public static function day(): int
    {
        return 20;
    }

    private static function countCheats(int $duration, int $minimumSaving): void
    {
        $count = 0;

        foreach (self::$distances as $cell => $distance) {
            $y = intdiv($cell, self::$width);
            $x = $cell % self::$width;

            for ($dy = -$duration; $dy <= $duration; $dy++) {
                $reach = $duration - abs($dy);

                for ($dx = -$reach; $dx <= $reach; $dx++) {
                    $target = self::$distances[($y + $dy) * self::$width + $x + $dx] ?? null;

                    if ($target !== null && $x + $dx >= 0 && $x + $dx < self::$width && $target - $distance - abs(
                            $dy,
                        ) - abs($dx) >= $minimumSaving) {
                        $count++;
                    }
                }
            }
        }

        self::result($count);
    }
}
