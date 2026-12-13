<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2024;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class RamRun extends Task
{
    private const array DIRECTIONS = [[-1, 0], [0, 1], [1, 0], [0, -1]];

    private const int EXAMPLE_SIZE  = 7;
    private const int EXAMPLE_BYTES = 12;
    private const int INPUT_SIZE    = 71;
    private const int INPUT_BYTES   = 1024;

    private static array $bytes = [];
    private static int   $size  = 0;

    public static function run(string $file): void
    {
        self::$bytes = array_map(
            static fn (string $line): array => array_map(intval(...), explode(',', trim($line))),
            File::lines($file),
        );

        $isExample  = max(array_merge(...self::$bytes)) < self::EXAMPLE_SIZE;
        self::$size = $isExample ? self::EXAMPLE_SIZE : self::INPUT_SIZE;

        self::result(self::shortestPath($isExample ? self::EXAMPLE_BYTES : self::INPUT_BYTES));
        self::findBlockingByte();
    }

    public static function day(): int
    {
        return 18;
    }

    private static function findBlockingByte(): void
    {
        $low  = 0;
        $high = count(self::$bytes);

        while ($low < $high) {
            $middle = intdiv($low + $high, 2);

            if (self::shortestPath($middle + 1) === null) {
                $high = $middle;
            } else {
                $low = $middle + 1;
            }
        }

        self::result(implode(',', self::$bytes[$low]));
    }

    private static function shortestPath(int $fallen): ?int
    {
        $blocked = [];

        foreach (array_slice(self::$bytes, 0, $fallen) as [$x, $y]) {
            $blocked[$y * self::$size + $x] = true;
        }

        $goal    = self::$size - 1;
        $queue   = [[0, 0, 0]];
        $visited = [0 => true];

        for ($i = 0; $i < count($queue); $i++) {
            [$x, $y, $steps] = $queue[$i];

            if ($x === $goal && $y === $goal) {
                return $steps;
            }

            foreach (self::DIRECTIONS as [$dy, $dx]) {
                $nx   = $x + $dx;
                $ny   = $y + $dy;
                $cell = $ny * self::$size + $nx;

                if ($nx < 0 || $ny < 0 || $nx >= self::$size || $ny >= self::$size || isset($blocked[$cell]) || isset($visited[$cell])) {
                    continue;
                }

                $visited[$cell] = true;
                $queue[]        = [$nx, $ny, $steps + 1];
            }
        }

        return null;
    }
}
