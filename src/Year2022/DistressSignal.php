<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2022;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class DistressSignal extends Task
{
    private const array DIVIDERS = [[[2]], [[6]]];

    public static function day(): int
    {
        return 13;
    }

    protected static function parse(string $file): array
    {
        return array_map(
            static fn (string $line): array => json_decode(trim($line), true),
            File::lines($file),
        );
    }

    protected static function partOne(array $packets): int
    {
        $sum = 0;

        foreach (array_chunk($packets, 2) as $index => [$left, $right]) {
            $sum += self::compare($left, $right) < 0 ? $index + 1 : 0;
        }

        return $sum;
    }

    protected static function partTwo(array $packets): int
    {
        $packets = [...$packets, ...self::DIVIDERS];

        usort($packets, self::compare(...));

        return array_product(
            array_map(
                static fn (array $divider): int => array_search($divider, $packets, true) + 1,
                self::DIVIDERS,
            ),
        );
    }

    private static function compare(int|array $left, int|array $right): int
    {
        if (is_int($left) && is_int($right)) {
            return $left <=> $right;
        }

        $left  = (array) $left;
        $right = (array) $right;

        foreach ($left as $index => $value) {
            if (!array_key_exists($index, $right)) {
                return 1;
            }

            if (($result = self::compare($value, $right[$index])) !== 0) {
                return $result;
            }
        }

        return count($left) <=> count($right);
    }
}
