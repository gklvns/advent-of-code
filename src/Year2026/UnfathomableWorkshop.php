<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2026;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;
use SplPriorityQueue;
use SplQueue;

final class UnfathomableWorkshop extends Task
{
    private const int EXPANSIONS = 8;

    private const string ROOT = 'T';

    private const int RIGHT = 1;
    private const int LEFT  = 3;

    private const array STEPS = [[-1, 0], [0, 1], [1, 0], [0, -1]];

    public static function run(string $file): void
    {
        $rooms = self::parse(File::contents($file));
        $size  = strlen($rooms[self::ROOT]['recursive'][0]);

        $distances = array_map(static fn (array $room): array => self::roomDistances($room['mundane'], $size), $rooms);

        for ($level = 0; $level <= self::EXPANSIONS; $level++) {
            $distances = array_map(
                static fn (array $room): array => self::blockDistances($room['recursive'], $distances, $size),
                $rooms,
            );
        }

        self::result($distances[self::ROOT][self::LEFT][self::RIGHT]);
    }

    public static function day(): int
    {
        return 12;
    }

    /**
     * @return array<string, array{recursive: string[], mundane: string[]}>
     */
    private static function parse(string $contents): array
    {
        preg_match_all(
            '/Room "(.)":\s+((?:[^\s#.][^\n]*\n)+)\s*((?:[#.][^\n]*(?:\n|$))+)/',
            $contents,
            $matches,
            PREG_SET_ORDER,
        );

        $rooms = [];

        foreach ($matches as [, $name, $recursive, $mundane]) {
            $rooms[$name] = [
                'recursive' => preg_split('/\R/', trim($recursive)),
                'mundane'   => preg_split('/\R/', trim($mundane)),
            ];
        }

        return $rooms;
    }

    /**
     * @return int[][]
     */
    private static function roomDistances(array $map, int $size): array
    {
        $middle    = intdiv($size, 2);
        $doorways  = [[0, $middle], [$middle, $size - 1], [$size - 1, $middle], [$middle, 0]];
        $distances = [];

        foreach ($doorways as $from => [$y, $x]) {
            $seen  = [$y * $size + $x => 0];
            $queue = new SplQueue();
            $queue->enqueue([$y, $x]);

            while (!$queue->isEmpty()) {
                [$y, $x] = $queue->dequeue();

                foreach (self::STEPS as [$dy, $dx]) {
                    [$ny, $nx] = [$y + $dy, $x + $dx];

                    if (($map[$ny][$nx] ?? '#') !== '.' || $ny < 0 || $nx < 0 || isset($seen[$ny * $size + $nx])) {
                        continue;
                    }

                    $seen[$ny * $size + $nx] = $seen[$y * $size + $x] + 1;
                    $queue->enqueue([$ny, $nx]);
                }
            }

            foreach ($doorways as $to => [$ty, $tx]) {
                $distances[$from][$to] = $seen[$ty * $size + $tx] ?? PHP_INT_MAX;
            }
        }

        return $distances;
    }

    /**
     * @param string[]               $layout
     * @param array<string, int[][]> $distances
     *
     * @return int[][]
     */
    private static function blockDistances(array $layout, array $distances, int $size): array
    {
        $middle = intdiv($size, 2);
        $outer  = [[0, $middle], [$middle, $size - 1], [$size - 1, $middle], [$middle, 0]];
        $result = [];

        foreach ($outer as $from => [$row, $column]) {
            $best = self::dijkstra($layout, $distances, $size, ($row * $size + $column) * 4 + $from);

            foreach ($outer as $to => [$targetRow, $targetColumn]) {
                $result[$from][$to] = $best[($targetRow * $size + $targetColumn) * 4 + $to] ?? PHP_INT_MAX;
            }
        }

        return $result;
    }

    /**
     * @param string[]               $layout
     * @param array<string, int[][]> $distances
     *
     * @return array<int, int>
     */
    private static function dijkstra(array $layout, array $distances, int $size, int $source): array
    {
        $best = [$source => 0];

        $queue = new SplPriorityQueue();
        $queue->setExtractFlags(SplPriorityQueue::EXTR_BOTH);
        $queue->insert($source, 0);

        while (!$queue->isEmpty()) {
            ['data' => $node, 'priority' => $priority] = $queue->extract();
            $cost = -$priority;

            if ($cost > $best[$node]) {
                continue;
            }

            $moves   = [];
            $cell    = intdiv($node, 4);
            $doorway = $node % 4;

            [$row, $column] = [intdiv($cell, $size), $cell % $size];

            foreach ($distances[$layout[$row][$column]][$doorway] as $other => $distance) {
                if ($other !== $doorway && $distance !== PHP_INT_MAX) {
                    $moves[$cell * 4 + $other] = $distance;
                }
            }

            [$dy, $dx] = self::STEPS[$doorway];
            [$nr, $nc] = [$row + $dy, $column + $dx];

            if ($nr >= 0 && $nc >= 0 && $nr < $size && $nc < $size) {
                $moves[($nr * $size + $nc) * 4 + ($doorway + 2) % 4] = 1;
            }

            foreach ($moves as $next => $distance) {
                if ($cost + $distance < ($best[$next] ?? PHP_INT_MAX)) {
                    $best[$next] = $cost + $distance;
                    $queue->insert($next, -$best[$next]);
                }
            }
        }

        return $best;
    }
}
