<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2024;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class LinenLayout extends Task
{
    public static function day(): int
    {
        return 19;
    }

    protected static function parse(string $file): array
    {
        $lines = array_map(trim(...), File::lines($file));

        return [array_flip(explode(', ', array_shift($lines))), $lines];
    }

    protected static function partOne(array $onsen): int
    {
        return count(array_filter(self::arrangements($onsen)));
    }

    protected static function partTwo(array $onsen): int
    {
        return array_sum(self::arrangements($onsen));
    }

    private static function arrangements(array $onsen): array
    {
        [$patterns, $designs] = $onsen;

        $longest = max(array_map(strlen(...), array_keys($patterns)));

        return array_map(
            static fn (string $design): int => self::countArrangements($design, $patterns, $longest),
            $designs,
        );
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
