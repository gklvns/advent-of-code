<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2024;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class PlutonianPebbles extends Task
{
    private const int SHORT_BLINKS = 25;
    private const int LONG_BLINKS  = 75;
    private const int MULTIPLIER   = 2024;

    public static function day(): int
    {
        return 11;
    }

    protected static function parse(string $file): array
    {
        return array_count_values(array_map(intval(...), preg_split('/\s+/', trim(File::contents($file)))));
    }

    protected static function partOne(array $stones): int
    {
        return self::countStones($stones, self::SHORT_BLINKS);
    }

    protected static function partTwo(array $stones): int
    {
        return self::countStones($stones, self::LONG_BLINKS);
    }

    private static function countStones(array $stones, int $blinks): int
    {
        for ($i = 0; $i < $blinks; $i++) {
            $next = [];

            foreach ($stones as $stone => $count) {
                foreach (self::blink($stone) as $result) {
                    $next[$result] = ($next[$result] ?? 0) + $count;
                }
            }

            $stones = $next;
        }

        return array_sum($stones);
    }

    private static function blink(int $stone): array
    {
        if ($stone === 0) {
            return [1];
        }

        $digits = (string) $stone;
        $length = strlen($digits);

        if ($length % 2 === 0) {
            return [(int) substr($digits, 0, $length / 2), (int) substr($digits, $length / 2)];
        }

        return [$stone * self::MULTIPLIER];
    }
}
