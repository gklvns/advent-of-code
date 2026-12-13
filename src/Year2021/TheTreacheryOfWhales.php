<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2021;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class TheTreacheryOfWhales extends Task
{
    public static function run(string $file): void
    {
        $crabs = array_map(intval(...), explode(',', trim(File::contents($file))));

        $constant    = PHP_INT_MAX;
        $incremental = PHP_INT_MAX;

        for ($target = min($crabs), $last = max($crabs); $target <= $last; $target++) {
            $constantCost    = 0;
            $incrementalCost = 0;

            foreach ($crabs as $crab) {
                $distance = abs($crab - $target);

                $constantCost    += $distance;
                $incrementalCost += intdiv($distance * ($distance + 1), 2);
            }

            $constant    = min($constant, $constantCost);
            $incremental = min($incremental, $incrementalCost);
        }

        self::result($constant);
        self::result($incremental);
    }

    public static function day(): int
    {
        return 7;
    }
}
