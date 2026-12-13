<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2023;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class Trebuchet extends Task
{
    private const array WORDS = ['one', 'two', 'three', 'four', 'five', 'six', 'seven', 'eight', 'nine'];

    public static function day(): int
    {
        return 1;
    }

    protected static function parse(string $file): array
    {
        return array_map(trim(...), File::lines($file));
    }

    protected static function partOne(array $lines): int
    {
        return self::sumCalibrationValues($lines, '/\d/');
    }

    protected static function partTwo(array $lines): int
    {
        return self::sumCalibrationValues($lines, '/(?=(\d|' . implode('|', self::WORDS) . '))/');
    }

    private static function sumCalibrationValues(array $lines, string $pattern): int
    {
        $sum = 0;

        foreach ($lines as $line) {
            preg_match_all($pattern, $line, $matches);

            $tokens = $matches[1] ?? $matches[0];

            if ($tokens === []) {
                continue;
            }

            $sum += self::digit(reset($tokens)) * 10 + self::digit(end($tokens));
        }

        return $sum;
    }

    private static function digit(string $token): int
    {
        return ctype_digit($token) ? (int) $token : array_search($token, self::WORDS, true) + 1;
    }
}
