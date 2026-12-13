<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2021;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;
use SplPriorityQueue;

final class Amphipod extends Task
{
    private const array COSTS = ['A' => 1, 'B' => 10, 'C' => 100, 'D' => 1000];

    private const array DOORS = [2, 4, 6, 8];

    private const int HALLWAY = 11;

    private const array UNFOLDED = ['D#C#B#A', 'D#B#A#C'];

    public static function day(): int
    {
        return 23;
    }

    protected static function parse(string $file): array
    {
        $rows = [];

        foreach (array_slice(File::lines($file), 2, 2) as $line) {
            $rows[] = array_values(array_filter(str_split(trim($line)), static fn (string $char): bool => $char !== '#'));
        }

        return $rows;
    }

    protected static function partOne(array $rows): int
    {
        return self::organize($rows);
    }

    protected static function partTwo(array $rows): int
    {
        return self::organize([
            $rows[0],
            ...array_map(static fn (string $row): array => explode('#', $row), self::UNFOLDED),
            $rows[1],
        ]);
    }

    private static function organize(array $rows): int
    {
        $depth = count($rows);
        $rooms = [];

        foreach (self::DOORS as $room => $door) {
            $rooms[$room] = implode('', array_column($rows, $room));
        }

        $start = str_repeat('.', self::HALLWAY) . '|' . implode('|', $rooms);
        $goal  = str_repeat('.', self::HALLWAY) . '|' . implode(
                '|',
                array_map(
                    static fn (string $type): string => str_repeat($type, $depth),
                    array_keys(self::COSTS),
                ),
            );

        $energies = [$start => 0];
        $queue    = new SplPriorityQueue();

        $queue->insert($start, 0);

        while (!$queue->isEmpty()) {
            $state  = $queue->extract();
            $energy = $energies[$state];

            if ($state === $goal) {
                return $energy;
            }

            foreach (self::moves($state) as [$next, $cost]) {
                $total = $energy + $cost;

                if ($total < ($energies[$next] ?? PHP_INT_MAX)) {
                    $energies[$next] = $total;

                    $queue->insert($next, -$total);
                }
            }
        }

        return -1;
    }

    private static function moves(string $state): array
    {
        $parts   = explode('|', $state);
        $hallway = $parts[0];
        $rooms   = array_slice($parts, 1);
        $types   = array_keys(self::COSTS);
        $moves   = [];

        foreach ($rooms as $room => $content) {
            $type = $types[$room];

            if (preg_match('/^\.*' . $type . '*$/', $content)) {
                continue;
            }

            $index = strspn($content, '.');
            $door  = self::DOORS[$room];
            $amph  = $content[$index];

            for ($direction = -1; $direction <= 1; $direction += 2) {
                for ($position = $door + $direction; $position >= 0 && $position < self::HALLWAY && $hallway[$position] === '.'; $position += $direction) {
                    if (in_array($position, self::DOORS, true)) {
                        continue;
                    }

                    $nextHallway              = $hallway;
                    $nextHallway[$position]   = $amph;
                    $nextRooms                = $rooms;
                    $nextRooms[$room][$index] = '.';

                    $moves[] = [
                        $nextHallway . '|' . implode('|', $nextRooms),
                        ($index + 1 + abs($door - $position)) * self::COSTS[$amph],
                    ];
                }
            }
        }

        foreach (str_split($hallway) as $position => $amph) {
            if ($amph === '.') {
                continue;
            }

            $room    = array_search($amph, $types, true);
            $content = $rooms[$room];
            $door    = self::DOORS[$room];

            if (!preg_match('/^\.*' . $amph . '*$/', $content)) {
                continue;
            }

            $step  = $door <=> $position;
            $clear = true;

            for ($cell = $position + $step; $cell !== $door + $step; $cell += $step) {
                $clear = $clear && $hallway[$cell] === '.';
            }

            if (!$clear) {
                continue;
            }

            $slot = strspn($content, '.') - 1;

            $nextHallway             = $hallway;
            $nextHallway[$position]  = '.';
            $nextRooms               = $rooms;
            $nextRooms[$room][$slot] = $amph;

            $moves[] = [
                $nextHallway . '|' . implode('|', $nextRooms),
                (abs($door - $position) + $slot + 1) * self::COSTS[$amph],
            ];
        }

        return $moves;
    }
}
