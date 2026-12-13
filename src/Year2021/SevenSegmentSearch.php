<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2021;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class SevenSegmentSearch extends Task
{
    private const array UNIQUE_LENGTHS = [2, 3, 4, 7];

    public static function day(): int
    {
        return 8;
    }

    protected static function parse(string $file): array
    {
        return array_map(
            static fn (string $line): array => array_map(
                static fn (string $part): array => array_map(
                    static function (string $word): string {
                        $letters = str_split($word);

                        sort($letters);

                        return implode('', $letters);
                    },
                    explode(' ', trim($part)),
                ),
                explode(' | ', trim($line)),
            ),
            File::lines($file),
        );
    }

    protected static function partOne(array $entries): int
    {
        $unique = 0;

        foreach ($entries as [, $outputs]) {
            $unique += count(
                array_filter($outputs, static fn (string $o): bool => in_array(strlen($o), self::UNIQUE_LENGTHS, true)),
            );
        }

        return $unique;
    }

    protected static function partTwo(array $entries): int
    {
        $sum = 0;

        foreach ($entries as [$patterns, $outputs]) {
            $one  = current(array_filter($patterns, static fn (string $p): bool => strlen($p) === 2));
            $four = current(array_filter($patterns, static fn (string $p): bool => strlen($p) === 4));

            $digits = [];

            foreach ($patterns as $pattern) {
                $digits[$pattern] = self::identify($pattern, $one, $four);
            }

            $sum += (int) implode('', array_map(static fn (string $o): int => $digits[$o], $outputs));
        }

        return $sum;
    }

    private static function identify(string $pattern, string $one, string $four): int
    {
        $withOne  = count(array_intersect(str_split($pattern), str_split($one)));
        $withFour = count(array_intersect(str_split($pattern), str_split($four)));

        return match (strlen($pattern)) {
            2 => 1,
            3 => 7,
            4 => 4,
            7 => 8,
            5 => $withOne === 2 ? 3 : ($withFour === 3 ? 5 : 2),
            default => $withFour === 4 ? 9 : ($withOne === 2 ? 0 : 6),
        };
    }
}
