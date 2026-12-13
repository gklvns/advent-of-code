<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2024;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;
use SplPriorityQueue;

final class ReindeerMaze extends Task
{
    private const array DIRECTIONS = [[-1, 0], [0, 1], [1, 0], [0, -1]];

    private const int TURN_COST = 1000;

    public static function day(): int
    {
        return 16;
    }

    protected static function parse(string $file): array
    {
        return array_map(trim(...), File::lines($file));
    }

    protected static function partOne(array $grid): int
    {
        return self::explore($grid)[0];
    }

    protected static function partTwo(array $grid): int
    {
        return self::explore($grid)[1];
    }

    private static function explore(array $grid): array
    {
        $width = strlen($grid[0]);

        foreach ($grid as $y => $row) {
            if (($x = strpos($row, 'S')) !== false) {
                $start = ($y * $width + $x) * 4 + 1;
            }

            if (($x = strpos($row, 'E')) !== false) {
                $end = $y * $width + $x;
            }
        }

        $costs        = [$start => 0];
        $predecessors = [];
        $queue        = new SplPriorityQueue();

        $queue->insert($start, 0);

        while (!$queue->isEmpty()) {
            $state = $queue->extract();
            $cost  = $costs[$state];
            $d     = $state % 4;
            $cell  = intdiv($state, 4);

            foreach (
                [
                    [$state, 0, true],
                    [$cell * 4 + ($d + 1) % 4, self::TURN_COST, false],
                    [$cell * 4 + ($d + 3) % 4, self::TURN_COST, false],
                ] as [$next, $price, $forward]
            ) {
                if ($forward) {
                    [$dy, $dx] = self::DIRECTIONS[$d];

                    $ny = intdiv($cell, $width) + $dy;
                    $nx = $cell % $width + $dx;

                    if ($grid[$ny][$nx] === '#') {
                        continue;
                    }

                    $next  = ($ny * $width + $nx) * 4 + $d;
                    $price = 1;
                }

                $total = $cost + $price;

                if (!isset($costs[$next]) || $total < $costs[$next]) {
                    $costs[$next]        = $total;
                    $predecessors[$next] = [$state];

                    $queue->insert($next, -$total);
                } elseif ($total === $costs[$next]) {
                    $predecessors[$next][] = $state;
                }
            }
        }

        $best = min(array_map(static fn (int $d): int => $costs[$end * 4 + $d] ?? PHP_INT_MAX, range(0, 3)));

        $stack = [];

        foreach (range(0, 3) as $d) {
            if (($costs[$end * 4 + $d] ?? null) === $best) {
                $stack[] = $end * 4 + $d;
            }
        }

        $visited = [];
        $tiles   = [];

        while ($stack !== []) {
            $state = array_pop($stack);

            if (isset($visited[$state])) {
                continue;
            }

            $visited[$state]          = true;
            $tiles[intdiv($state, 4)] = true;

            foreach ($predecessors[$state] ?? [] as $previous) {
                $stack[] = $previous;
            }
        }

        return [$best, count($tiles)];
    }
}
