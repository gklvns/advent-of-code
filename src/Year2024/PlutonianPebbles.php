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
 
    private static array $stones = [];

    public static function run(string $file): void
    {
        self::$stones = array_count_values(array_map(intval(...), preg_split('/\s+/', trim(File::contents($file)))));

        self::countStones(self::SHORT_BLINKS);
        self::countStones(self::LONG_BLINKS);
    }

    public static function day(): int
    {
        return 11;
    }

    private static function countStones(int $blinks): void
    {
        $stones = self::$stones;

        for ($i = 0; $i < $blinks; $i++) {
            $next = [];

            foreach ($stones as $stone => $count) {
                foreach (self::blink($stone) as $result) {
                    $next[$result] = ($next[$result] ?? 0) + $count;
                }
            }

            $stones = $next;
        }

        self::result(array_sum($stones));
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
