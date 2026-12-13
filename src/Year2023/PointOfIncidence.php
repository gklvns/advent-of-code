<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2023;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class PointOfIncidence extends Task
{
    private const int ROW_WEIGHT = 100;

    public static function day(): int
    {
        return 13;
    }

    protected static function parse(string $file): array
    {
        return array_map(
            static fn (string $block): array => array_map(trim(...), preg_split('/\R/', trim($block))),
            preg_split('/\R\R/', trim(File::contents($file))),
        );
    }

    protected static function partOne(array $patterns): int
    {
        return self::summarize($patterns, 0);
    }

    protected static function partTwo(array $patterns): int
    {
        return self::summarize($patterns, 1);
    }

    private static function summarize(array $patterns, int $smudges): int
    {
        $sum = 0;

        foreach ($patterns as $rows) {
            $columns = array_map(
                static fn (int $x): string => implode('', array_column(array_map(str_split(...), $rows), $x)),
                range(0, strlen($rows[0]) - 1),
            );

            $sum += self::ROW_WEIGHT * self::findReflection($rows, $smudges) + self::findReflection($columns, $smudges);
        }

        return $sum;
    }

    private static function findReflection(array $lines, int $smudges): int
    {
        $count = count($lines);

        for ($line = 1; $line < $count; $line++) {
            $differences = 0;

            for ($i = 0; $i < min($line, $count - $line) && $differences <= $smudges; $i++) {
                $differences += self::differences($lines[$line - 1 - $i], $lines[$line + $i]);
            }

            if ($differences === $smudges) {
                return $line;
            }
        }

        return 0;
    }

    private static function differences(string $a, string $b): int
    {
        return count(array_diff_assoc(str_split($a), str_split($b)));
    }
}
