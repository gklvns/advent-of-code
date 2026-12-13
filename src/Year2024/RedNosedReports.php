<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2024;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class RedNosedReports extends Task
{
    private const int MAX_STEP = 3;

    public static function day(): int
    {
        return 2;
    }

    protected static function parse(string $file): array
    {
        return array_map(
            static fn (string $line): array => array_map(intval(...), explode(' ', trim($line))),
            File::lines($file),
        );
    }

    protected static function partOne(array $reports): int
    {
        return count(array_filter($reports, self::isSafe(...)));
    }

    protected static function partTwo(array $reports): int
    {
        return count(array_filter($reports, self::isSafeWithRemoval(...)));
    }

    private static function isSafeWithRemoval(array $report): bool
    {
        if (self::isSafe($report)) {
            return true;
        }

        foreach (array_keys($report) as $index) {
            $copy = $report;

            unset($copy[$index]);

            if (self::isSafe(array_values($copy))) {
                return true;
            }
        }

        return false;
    }

    private static function isSafe(array $report): bool
    {
        $direction = $report[1] <=> $report[0];

        for ($i = 1, $count = count($report); $i < $count; $i++) {
            $diff = ($report[$i] - $report[$i - 1]) * $direction;

            if ($diff < 1 || $diff > self::MAX_STEP) {
                return false;
            }
        }

        return true;
    }
}
