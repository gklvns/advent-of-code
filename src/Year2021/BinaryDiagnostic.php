<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2021;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class BinaryDiagnostic extends Task
{
    public static function run(string $file): void
    {
        $numbers = array_map(trim(...), File::lines($file));
        $length  = strlen($numbers[0]);

        $gamma = '';

        for ($bit = 0; $bit < $length; $bit++) {
            $gamma .= self::mostCommon($numbers, $bit);
        }

        $epsilon = strtr($gamma, '01', '10');

        self::result(bindec($gamma) * bindec($epsilon));
        self::result(bindec(self::filter($numbers, true)) * bindec(self::filter($numbers, false)));
    }

    public static function day(): int
    {
        return 3;
    }

    private static function mostCommon(array $numbers, int $bit): string
    {
        $ones = count(array_filter($numbers, static fn (string $number): bool => $number[$bit] === '1'));

        return $ones * 2 >= count($numbers) ? '1' : '0';
    }

    private static function filter(array $numbers, bool $keepMostCommon): string
    {
        for ($bit = 0; count($numbers) > 1; $bit++) {
            $common = self::mostCommon($numbers, $bit);
            $keep   = $keepMostCommon ? $common : ($common === '1' ? '0' : '1');

            $numbers = array_values(array_filter($numbers, static fn (string $number): bool => $number[$bit] === $keep),
            );
        }

        return $numbers[0];
    }
}
