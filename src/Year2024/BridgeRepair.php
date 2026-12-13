<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2024;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class BridgeRepair extends Task
{
    private static array $equations = [];

    public static function run(string $file): void
    {
        self::$equations = array_map(
            static function (string $line): array {
                [$target, $numbers] = explode(': ', trim($line));

                return [(int) $target, array_map(intval(...), explode(' ', $numbers))];
            },
            File::lines($file),
        );

        self::sumCalibrations(false);
        self::sumCalibrations(true);
    }

    public static function day(): int
    {
        return 7;
    }

    private static function sumCalibrations(bool $concatenate): void
    {
        $sum = 0;

        foreach (self::$equations as [$target, $numbers]) {
            if (self::canSolve($target, $numbers, 1, $numbers[0], $concatenate)) {
                $sum += $target;
            }
        }

        self::result($sum);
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
