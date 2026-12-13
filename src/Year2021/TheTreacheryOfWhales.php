<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2021;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class TheTreacheryOfWhales extends Task
{
    public static function day(): int
    {
        return 7;
    }

    protected static function parse(string $file): array
    {
        return array_map(intval(...), explode(',', trim(File::contents($file))));
    }

    protected static function partOne(array $crabs): int
    {
        return self::cheapest($crabs, static fn (int $distance): int => $distance);
    }

    protected static function partTwo(array $crabs): int
    {
        return self::cheapest($crabs, static fn (int $distance): int => intdiv($distance * ($distance + 1), 2));
    }

    private static function cheapest(array $crabs, callable $fuel): int
    {
        $cheapest = PHP_INT_MAX;

        for ($target = min($crabs), $last = max($crabs); $target <= $last; $target++) {
            $cost = 0;

            foreach ($crabs as $crab) {
                $cost += $fuel(abs($crab - $target));
            }

            $cheapest = min($cheapest, $cost);
        }

        return $cheapest;
    }
}
