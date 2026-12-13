<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2020;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class PasswordPhilosophy extends Task
{
    public static function day(): int
    {
        return 2;
    }

    protected static function parse(string $file): array
    {
        return array_map(
            static function (string $line): array {
                preg_match('/^(\d+)-(\d+) (\w): (\w+)$/', trim($line), $matches);

                return [(int) $matches[1], (int) $matches[2], $matches[3], $matches[4]];
            },
            File::lines($file),
        );
    }

    protected static function partOne(array $policies): int
    {
        return count(
            array_filter(
                $policies,
                static fn (array $policy): bool => substr_count($policy[3], $policy[2]) >= $policy[0]
                    && substr_count($policy[3], $policy[2]) <= $policy[1],
            ),
        );
    }

    protected static function partTwo(array $policies): int
    {
        return count(
            array_filter(
                $policies,
                static fn (array $policy,
                ): bool => ($policy[3][$policy[0] - 1] === $policy[2]) !== ($policy[3][$policy[1] - 1] === $policy[2]),
            ),
        );
    }
}
