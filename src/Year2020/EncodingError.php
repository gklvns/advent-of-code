<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2020;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class EncodingError extends Task
{
    private const int EXAMPLE_LENGTH   = 20;
    private const int EXAMPLE_PREAMBLE = 5;
    private const int INPUT_PREAMBLE   = 25;

    public static function day(): int
    {
        return 9;
    }

    protected static function parse(string $file): array
    {
        return array_map(intval(...), File::lines($file));
    }

    protected static function partOne(array $numbers): ?int
    {
        return self::findInvalid($numbers);
    }

    protected static function partTwo(array $numbers): ?int
    {
        $target = self::findInvalid($numbers);

        if ($target === null) {
            return null;
        }

        for ($start = 0, $count = count($numbers); $start < $count; $start++) {
            $sum = 0;

            for ($end = $start; $end < $count && $sum < $target; $end++) {
                $sum += $numbers[$end];

                if ($sum === $target && $end > $start) {
                    $range = array_slice($numbers, $start, $end - $start + 1);

                    return min($range) + max($range);
                }
            }
        }

        return null;
    }

    private static function findInvalid(array $numbers): ?int
    {
        $preamble = count($numbers) === self::EXAMPLE_LENGTH ? self::EXAMPLE_PREAMBLE : self::INPUT_PREAMBLE;

        for ($i = $preamble, $count = count($numbers); $i < $count; $i++) {
            $window = array_flip(array_slice($numbers, $i - $preamble, $preamble));

            $valid = array_any(
                array_keys($window),
                static fn (int $a): bool => $numbers[$i] - $a !== $a && isset($window[$numbers[$i] - $a]),
            );

            if (!$valid) {
                return $numbers[$i];
            }
        }

        return null;
    }
}
