<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2021;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class BinaryDiagnostic extends Task
{
    public static function day(): int
    {
        return 3;
    }

    protected static function parse(string $file): array
    {
        return array_map(trim(...), File::lines($file));
    }

    protected static function partOne(array $numbers): int
    {
        $gamma = '';

        for ($bit = 0, $length = strlen($numbers[0]); $bit < $length; $bit++) {
            $gamma .= self::mostCommon($numbers, $bit);
        }

        return bindec($gamma) * bindec(strtr($gamma, '01', '10'));
    }

    protected static function partTwo(array $numbers): int
    {
        return bindec(self::filter($numbers, true)) * bindec(self::filter($numbers, false));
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

            $numbers = array_values(
                array_filter($numbers, static fn (string $number): bool => $number[$bit] === $keep),
            );
        }

        return $numbers[0];
    }
}
