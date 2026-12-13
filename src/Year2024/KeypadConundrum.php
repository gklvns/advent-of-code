<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2024;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class KeypadConundrum extends Task
{
    private const array NUMERIC = [
        '7' => [0, 0],
        '8' => [0, 1],
        '9' => [0, 2],
        '4' => [1, 0],
        '5' => [1, 1],
        '6' => [1, 2],
        '1' => [2, 0],
        '2' => [2, 1],
        '3' => [2, 2],
        '0' => [3, 1],
        'A' => [3, 2],
    ];

    private const array DIRECTIONAL = ['^' => [0, 1], 'A' => [0, 2], '<' => [1, 0], 'v' => [1, 1], '>' => [1, 2]];

    private const array NUMERIC_GAP     = [3, 0];
    private const array DIRECTIONAL_GAP = [0, 0];

    private const int SHORT_CHAIN = 2;
    private const int LONG_CHAIN  = 25;

    public static function day(): int
    {
        return 21;
    }

    protected static function parse(string $file): array
    {
        return array_map(trim(...), File::lines($file));
    }

    protected static function partOne(array $codes): int
    {
        return self::sumComplexities($codes, self::SHORT_CHAIN);
    }

    protected static function partTwo(array $codes): int
    {
        return self::sumComplexities($codes, self::LONG_CHAIN);
    }

    private static function sumComplexities(array $codes, int $robots): int
    {
        $cache = [];
        $sum   = 0;

        foreach ($codes as $code) {
            $length = 0;
            $from   = 'A';

            foreach (str_split($code) as $to) {
                $length += min(
                    array_map(
                        static function (string $path) use ($robots, &$cache): int {
                            return self::length($path, $robots, $cache);
                        },
                        self::paths(self::NUMERIC, self::NUMERIC_GAP, $from, $to),
                    ),
                );
                $from   = $to;
            }

            $sum += $length * (int) $code;
        }

        return $sum;
    }

    private static function length(string $sequence, int $robots, array &$cache): int
    {
        if ($robots === 0) {
            return strlen($sequence);
        }

        $key = "$sequence|$robots";

        if (isset($cache[$key])) {
            return $cache[$key];
        }

        $length = 0;
        $from   = 'A';

        foreach (str_split($sequence) as $to) {
            $length += min(
                array_map(
                    static function (string $path) use ($robots, &$cache): int {
                        return self::length($path, $robots - 1, $cache);
                    },
                    self::paths(self::DIRECTIONAL, self::DIRECTIONAL_GAP, $from, $to),
                ),
            );
            $from   = $to;
        }

        return $cache[$key] = $length;
    }

    private static function paths(array $keypad, array $gap, string $from, string $to): array
    {
        [$fy, $fx] = $keypad[$from];
        [$ty, $tx] = $keypad[$to];

        $vertical   = str_repeat($ty > $fy ? 'v' : '^', abs($ty - $fy));
        $horizontal = str_repeat($tx > $fx ? '>' : '<', abs($tx - $fx));
        $paths      = [];

        if ([$ty, $fx] !== $gap) {
            $paths[] = $vertical . $horizontal . 'A';
        }

        if ([$fy, $tx] !== $gap) {
            $paths[] = $horizontal . $vertical . 'A';
        }

        return $paths;
    }
}
