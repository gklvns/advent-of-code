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

    public static function day(): int
    {
        return 20;
    }

    protected static function parse(string $file): array
    {
        $grid  = array_map(trim(...), File::lines($file));
        $width = strlen($grid[0]);

        foreach ($grid as $y => $row) {
            if (($x = strpos($row, 'S')) !== false) {
                $y0 = $y;
                $x0 = $x;
            }
        }

        $distances = [$y0 * $width + $x0 => 0];

        for ($y = $y0, $x = $x0, $steps = 0, $moved = true; $moved;) {
            $moved = false;

            foreach (self::DIRECTIONS as [$dy, $dx]) {
                $cell = ($y + $dy) * $width + $x + $dx;

                if ($grid[$y + $dy][$x + $dx] !== '#' && !isset($distances[$cell])) {
                    $distances[$cell] = ++$steps;

                    $y += $dy;
                    $x += $dx;
                    $moved = true;

                    break;
                }
            }
        }

        return [$distances, $width];
    }

    protected static function partOne(array $track): int
    {
        return self::countCheats($track, self::SHORT_CHEAT);
    }

    protected static function partTwo(array $track): int
    {
        return self::countCheats($track, self::LONG_CHEAT);
    }

    private static function countCheats(array $track, int $duration): int
    {
        [$distances, $width] = $track;

        $savings       = $width === self::EXAMPLE_WIDTH ? self::EXAMPLE_SAVINGS : self::INPUT_SAVINGS;
        $minimumSaving = $savings[$duration];
        $count         = 0;

        foreach ($distances as $cell => $distance) {
            $y = intdiv($cell, $width);
            $x = $cell % $width;

            for ($dy = -$duration; $dy <= $duration; $dy++) {
                $reach = $duration - abs($dy);

                for ($dx = -$reach; $dx <= $reach; $dx++) {
                    $target = $distances[($y + $dy) * $width + $x + $dx] ?? null;

                    if ($target !== null && $x + $dx >= 0 && $x + $dx < $width && $target - $distance - abs($dy) - abs($dx) >= $minimumSaving) {
                        $count++;
                    }
                }
            }
        }

        return $count;
    }
}
