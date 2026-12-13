<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2024;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class HistorianHysteria extends Task
{
    public static function day(): int
    {
        return 1;
    }

    protected static function parse(string $file): array
    {
        $left  = [];
        $right = [];

        foreach (File::lines($file) as $line) {
            [$a, $b] = array_map(intval(...), preg_split('/\s+/', trim($line)));

            $left[]  = $a;
            $right[] = $b;
        }

        return [$left, $right];
    }

    protected static function partOne(array $lists): int
    {
        [$left, $right] = $lists;

        sort($left);
        sort($right);

        return array_sum(array_map(static fn (int $a, int $b): int => abs($a - $b), $left, $right));
    }

    protected static function partTwo(array $lists): int
    {
        [$left, $right] = $lists;

        $counts = array_count_values($right);

        return array_sum(array_map(static fn (int $id): int => $id * ($counts[$id] ?? 0), $left));
    }
}
