<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2023;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class Trebuchet extends Task
{
    private const array WORDS = ['one', 'two', 'three', 'four', 'five', 'six', 'seven', 'eight', 'nine'];

    private static array $lines = [];

    public static function run(string $file): void
    {
        self::$lines = array_map(trim(...), File::lines($file));

        self::sumCalibrationValues('/\d/');
        self::sumCalibrationValues('/(?=(\d|' . implode('|', self::WORDS) . '))/');
    }

    public static function day(): int
    {
        return 1;
    }

    private static function sumCalibrationValues(string $pattern): void
    {
        $sum = 0;

        foreach (self::$lines as $line) {
            preg_match_all($pattern, $line, $matches);

            $tokens = $matches[1] ?? $matches[0];

            if ($tokens === []) {
                continue;
            }

            $sum += self::digit(reset($tokens)) * 10 + self::digit(end($tokens));
        }

        self::result($sum);
    }

    private static function digit(string $token): int
    {
        return ctype_digit($token) ? (int) $token : array_search($token, self::WORDS, true) + 1;
    }
}
