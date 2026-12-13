<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2023;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class CubeConundrum extends Task
{
    private const array LIMITS = ['red' => 12, 'green' => 13, 'blue' => 14];

    public static function day(): int
    {
        return 2;
    }

    protected static function parse(string $file): array
    {
        $games = [];

        foreach (File::lines($file) as $line) {
            preg_match('/^Game (\d+):/', $line, $game);
            preg_match_all('/(\d+) (red|green|blue)/', $line, $draws, PREG_SET_ORDER);

            $maximums = ['red' => 0, 'green' => 0, 'blue' => 0];

            foreach ($draws as [, $count, $color]) {
                $maximums[$color] = max($maximums[$color], (int) $count);
            }

            $games[(int) $game[1]] = $maximums;
        }

        return $games;
    }

    protected static function partOne(array $games): int
    {
        $possible = 0;

        foreach ($games as $id => $maximums) {
            $possible += array_all(
                self::LIMITS,
                static fn (int $limit, string $color): bool => $maximums[$color] <= $limit,
            ) ? $id : 0;
        }

        return $possible;
    }

    protected static function partTwo(array $games): int
    {
        return array_sum(array_map(array_product(...), $games));
    }
}
