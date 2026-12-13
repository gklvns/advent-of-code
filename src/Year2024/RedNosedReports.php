<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2024;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class RedNosedReports extends Task
{
    private const int MAX_STEP = 3;

    private static array $reports = [];

    public static function run(string $file): void
    {
        self::$reports = array_map(
            static fn (string $line): array => array_map(intval(...), explode(' ', trim($line))),
            File::lines($file),
        );

        self::countSafeReports();
        self::countDampenedReports();
    }

    public static function day(): int
    {
        return 2;
    }

    private static function countSafeReports(): void
    {
        self::result(count(array_filter(self::$reports, self::isSafe(...))));
    }

    private static function countDampenedReports(): void
    {
        self::result(count(array_filter(self::$reports, self::isSafeWithRemoval(...))));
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
