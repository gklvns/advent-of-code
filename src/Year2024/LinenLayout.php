<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2024;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class LinenLayout extends Task
{
    public static function run(string $file): void
    {
        $lines    = array_map(trim(...), File::lines($file));
        $patterns = array_flip(explode(', ', array_shift($lines)));
        $longest  = max(array_map(strlen(...), array_keys($patterns)));

        $possible = 0;
        $ways     = 0;

        foreach ($lines as $design) {
            $count = self::countArrangements($design, $patterns, $longest);

            $possible += $count > 0 ? 1 : 0;
            $ways     += $count;
        }

        self::result($possible);
        self::result($ways);
    }

    public static function day(): int
    {
        return 19;
    }

    private static function countArrangements(string $design, array $patterns, int $longest): int
    {
        $length = strlen($design);
        $counts = array_fill(0, $length + 1, 0);

        $counts[0] = 1;

        for ($end = 1; $end <= $length; $end++) {
            for ($size = 1; $size <= min($longest, $end); $size++) {
                if ($counts[$end - $size] > 0 && isset($patterns[substr($design, $end - $size, $size)])) {
                    $counts[$end] += $counts[$end - $size];
                }
            }
        }

        return $counts[$length];
    }
}
