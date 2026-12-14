<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2020;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Math;
use Gklvns\AdventOfCode\Task;

final class ShuttleSearch extends Task
{
    public static function day(): int
    {
        return 13;
    }

    protected static function parse(string $file): array
    {
        [$arrival, $schedule] = File::lines($file);

        $buses = [];

        foreach (explode(',', trim($schedule)) as $offset => $id) {
            if ($id !== 'x') {
                $buses[$offset] = (int) $id;
            }
        }

        return [(int) $arrival, $buses];
    }

    protected static function partOne(array $notes): int
    {
        [$arrival, $buses] = $notes;

        $waits = array_map(static fn (int $id): int => ($id - $arrival % $id) % $id, $buses);
        $best  = array_search(min($waits), $waits, true);

        return $buses[$best] * $waits[$best];
    }

    protected static function partTwo(array $notes): int
    {
        [, $buses] = $notes;

        $time = 0;
        $step = 1;

        foreach ($buses as $offset => $id) {
            while (($time + $offset) % $id !== 0) {
                $time += $step;
            }

            $step = Math::lcm($step, $id);
        }

        return $time;
    }
}
