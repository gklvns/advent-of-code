<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2023;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;
use SplPriorityQueue;

final class ClumsyCrucible extends Task
{
    private const array DIRECTIONS = [[-1, 0], [1, 0], [0, -1], [0, 1]];

    private static array $grid = [];

    public static function run(string $file): void
    {
        self::$grid = array_map(
            static fn (string $line): array => array_map(intval(...), str_split(trim($line))),
            File::lines($file),
        );

        self::result(self::minimumHeatLoss(1, 3));
        self::result(self::minimumHeatLoss(4, 10));
    }

    public static function day(): int
    {
        return 17;
    }

    private static function minimumHeatLoss(int $minimum, int $maximum): int
    {
        $height = count(self::$grid);
        $width  = count(self::$grid[0]);
        $costs  = [];
        $queue  = new SplPriorityQueue();

        foreach ([0, 1] as $axis) {
            $costs[$axis][0] = 0;

            $queue->insert([0, 0, $axis], 0);
        }

        while (!$queue->isEmpty()) {
            [$y, $x, $axis] = $queue->extract();

            $cost = $costs[$axis][$y * $width + $x];

            if ($y === $height - 1 && $x === $width - 1) {
                return $cost;
            }

            foreach (self::DIRECTIONS as $index => [$dy, $dx]) {
                if (intdiv($index, 2) === $axis) {
                    continue;
                }

                $total = $cost;

                for ($steps = 1; $steps <= $maximum; $steps++) {
                    $ny = $y + $dy * $steps;
                    $nx = $x + $dx * $steps;

                    if ($ny < 0 || $nx < 0 || $ny >= $height || $nx >= $width) {
                        break;
                    }

                    $total += self::$grid[$ny][$nx];

                    $cell = $ny * $width + $nx;
                    $next = 1 - $axis;

                    if ($steps >= $minimum && $total < ($costs[$next][$cell] ?? PHP_INT_MAX)) {
                        $costs[$next][$cell] = $total;

                        $queue->insert([$ny, $nx, $next], -$total);
                    }
                }
            }
        }

        return -1;
    }
}
