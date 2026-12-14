<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2020;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class LobbyLayout extends Task
{
    private const array DIRECTIONS = [
        'e'  => [1, 0],
        'w'  => [-1, 0],
        'ne' => [1, -1],
        'nw' => [0, -1],
        'se' => [0, 1],
        'sw' => [-1, 1],
    ];

    private const int DAYS = 100;

    public static function day(): int
    {
        return 24;
    }

    protected static function parse(string $file): array
    {
        $black = [];

        foreach (File::lines($file) as $line) {
            preg_match_all('/[ns]?[ew]/', trim($line), $steps);

            $q = 0;
            $r = 0;

            foreach ($steps[0] as $step) {
                $q += self::DIRECTIONS[$step][0];
                $r += self::DIRECTIONS[$step][1];
            }

            $key = $q . ',' . $r;

            if (isset($black[$key])) {
                unset($black[$key]);
            } else {
                $black[$key] = [$q, $r];
            }
        }

        return $black;
    }

    protected static function partOne(array $black): int
    {
        return count($black);
    }

    protected static function partTwo(array $black): int
    {
        for ($day = 0; $day < self::DAYS; $day++) {
            $counts = [];

            foreach ($black as [$q, $r]) {
                foreach (self::DIRECTIONS as [$dq, $dr]) {
                    $key          = ($q + $dq) . ',' . ($r + $dr);
                    $counts[$key] = ($counts[$key] ?? 0) + 1;
                }
            }

            $next = [];

            foreach ($counts as $key => $count) {
                if ($count === 2 || $count === 1 && isset($black[$key])) {
                    $next[$key] = array_map(intval(...), explode(',', $key));
                }
            }

            $black = $next;
        }

        return count($black);
    }
}
