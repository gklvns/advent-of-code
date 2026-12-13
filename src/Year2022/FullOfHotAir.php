<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2022;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class FullOfHotAir extends Task
{
    private const array DIGITS = ['=' => -2, '-' => -1, '0' => 0, '1' => 1, '2' => 2];

    private const string SYMBOLS = '012=-';

    public static function run(string $file): void
    {
        $sum = array_sum(array_map(self::decode(...), File::lines($file)));

        self::result(self::encode($sum));
    }

    public static function day(): int
    {
        return 25;
    }

    private static function decode(string $snafu): int
    {
        $number = 0;

        foreach (str_split(trim($snafu)) as $digit) {
            $number = $number * 5 + self::DIGITS[$digit];
        }

        return $number;
    }

    private static function encode(int $number): string
    {
        $snafu = '';

        while ($number > 0) {
            $remainder = $number % 5;
            $snafu     = self::SYMBOLS[$remainder] . $snafu;
            $number    = intdiv($number + 2, 5);
        }

        return $snafu === '' ? '0' : $snafu;
    }
}
