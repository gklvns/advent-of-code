<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2021;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;
use SplPriorityQueue;

final class Chiton extends Task
{
    private const array DIRECTIONS = [[-1, 0], [0, 1], [1, 0], [0, -1]];

    private const int TILES = 5;

    public static function day(): int
    {
        return 15;
    }

    protected static function parse(string $file): array
    {
        return array_map(
            static fn (string $line): array => array_map(intval(...), str_split(trim($line))),
            File::lines($file),
        );
    }

    protected static function partOne(array $grid): int
    {
        return self::lowestRisk($grid, 1);
    }

    protected static function partTwo(array $grid): int
    {
        return self::lowestRisk($grid, self::TILES);
    }

    private static function lowestRisk(array $grid, int $tiles): int
    {
        $height  = count($grid);
        $width   = count($grid[0]);
        $rows    = $height * $tiles;
        $columns = $width * $tiles;

        $risks = [0 => 0];
        $queue = new SplPriorityQueue();

        $queue->insert([0, 0], 0);

        while (!$queue->isEmpty()) {
            [$y, $x] = $queue->extract();

            $risk = $risks[$y * $columns + $x];

            if ($y === $rows - 1 && $x === $columns - 1) {
                return $risk;
            }

            foreach (self::DIRECTIONS as [$dy, $dx]) {
                $ny = $y + $dy;
                $nx = $x + $dx;

                if ($ny < 0 || $nx < 0 || $ny >= $rows || $nx >= $columns) {
                    continue;
                }

                $total = $risk + ($grid[$ny % $height][$nx % $width] + intdiv($ny, $height) + intdiv($nx, $width) - 1) % 9 + 1;
                $key   = $ny * $columns + $nx;

                if ($total < ($risks[$key] ?? PHP_INT_MAX)) {
                    $risks[$key] = $total;

                    $queue->insert([$ny, $nx], -$total);
                }
            }
        }

        return -1;
    }
}
