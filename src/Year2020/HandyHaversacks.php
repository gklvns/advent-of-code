<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2020;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class HandyHaversacks extends Task
{
    private const string TARGET = 'shiny gold';

    public static function day(): int
    {
        return 7;
    }

    protected static function parse(string $file): array
    {
        $rules = [];

        foreach (File::lines($file) as $line) {
            preg_match('/^(.+?) bags contain (.+)\.$/', trim($line), $matches);
            preg_match_all('/(\d+) (.+?) bags?/', $matches[2], $contents, PREG_SET_ORDER);

            $rules[$matches[1]] = [];

            foreach ($contents as [, $count, $color]) {
                $rules[$matches[1]][$color] = (int) $count;
            }
        }

        return $rules;
    }

    protected static function partOne(array $rules): int
    {
        return count(
            array_filter(
                array_keys($rules),
                static fn (string $color): bool => self::contains($rules, $color, self::TARGET),
            ),
        );
    }

    protected static function partTwo(array $rules): int
    {
        return self::countInside($rules, self::TARGET);
    }

    private static function contains(array $rules, string $color, string $target): bool
    {
        return array_any(
            array_keys($rules[$color]),
            static fn (string $inner): bool => $inner === $target || self::contains($rules, $inner, $target),
        );
    }

    private static function countInside(array $rules, string $color): int
    {
        $total = 0;

        foreach ($rules[$color] as $inner => $count) {
            $total += $count * (1 + self::countInside($rules, $inner));
        }

        return $total;
    }
}
