<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2023;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class MirageMaintenance extends Task
{
    public static function day(): int
    {
        return 9;
    }

    protected static function parse(string $file): array
    {
        return array_map(
            static fn (string $line): array => array_map(intval(...), preg_split('/\s+/', trim($line))),
            File::lines($file),
        );
    }

    protected static function partOne(array $histories): int
    {
        return array_sum(array_map(self::extrapolate(...), $histories));
    }

    protected static function partTwo(array $histories): int
    {
        return array_sum(array_map(static fn (array $values): int => self::extrapolate(array_reverse($values)), $histories));
    }

    private static function extrapolate(array $values): int
    {
        $sum = 0;

        while (array_any($values, static fn (int $value): bool => $value !== 0)) {
            $sum    += end($values);
            $values = array_map(
                static fn (int $a, int $b): int => $b - $a,
                array_slice($values, 0, -1),
                array_slice($values, 1),
            );
        }

        return $sum;
    }
}
