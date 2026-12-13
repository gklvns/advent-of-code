<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2024;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class BridgeRepair extends Task
{
    public static function day(): int
    {
        return 7;
    }

    protected static function parse(string $file): array
    {
        return array_map(
            static function (string $line): array {
                [$target, $numbers] = explode(': ', trim($line));

                return [(int) $target, array_map(intval(...), explode(' ', $numbers))];
            },
            File::lines($file),
        );
    }

    protected static function partOne(array $equations): int
    {
        return self::sumCalibrations($equations, false);
    }

    protected static function partTwo(array $equations): int
    {
        return self::sumCalibrations($equations, true);
    }

    private static function sumCalibrations(array $equations, bool $concatenate): int
    {
        $sum = 0;

        foreach ($equations as [$target, $numbers]) {
            if (self::canSolve($target, $numbers, 1, $numbers[0], $concatenate)) {
                $sum += $target;
            }
        }

        return $sum;
    }

    private static function canSolve(int $target, array $numbers, int $index, int $value, bool $concatenate): bool
    {
        if ($value > $target) {
            return false;
        }

        if ($index === count($numbers)) {
            return $value === $target;
        }

        $next = $numbers[$index];

        return self::canSolve($target, $numbers, $index + 1, $value + $next, $concatenate)
            || self::canSolve($target, $numbers, $index + 1, $value * $next, $concatenate)
            || $concatenate && self::canSolve($target, $numbers, $index + 1, (int) ($value . $next), $concatenate);
    }
}
