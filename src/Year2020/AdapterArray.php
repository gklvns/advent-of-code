<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2020;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class AdapterArray extends Task
{
    private const int MAX_GAP = 3;

    public static function day(): int
    {
        return 10;
    }

    protected static function parse(string $file): array
    {
        $joltages = array_map(intval(...), File::lines($file));

        sort($joltages);

        return [0, ...$joltages, end($joltages) + self::MAX_GAP];
    }

    protected static function partOne(array $chain): int
    {
        $gaps = array_count_values(
            array_map(
                static fn (int $previous, int $joltage): int => $joltage - $previous,
                array_slice($chain, 0, -1),
                array_slice($chain, 1),
            ),
        );

        return ($gaps[1] ?? 0) * ($gaps[3] ?? 0);
    }

    protected static function partTwo(array $chain): int
    {
        $ways = [0 => 1];

        foreach (array_slice($chain, 1) as $joltage) {
            $ways[$joltage] = 0;

            for ($gap = 1; $gap <= self::MAX_GAP; $gap++) {
                $ways[$joltage] += $ways[$joltage - $gap] ?? 0;
            }
        }

        return $ways[end($chain)];
    }
}
