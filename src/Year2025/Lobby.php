<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2025;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class Lobby extends Task
{
    private const int SHORT_LENGTH = 2;
    private const int LONG_LENGTH  = 12;

    private static array $input = [];

    public static function run(string $file): void
    {
        self::$input = File::lines($file);

        self::countMaximumJoltage(self::SHORT_LENGTH);
        self::countMaximumJoltage(self::LONG_LENGTH);
    }

    public static function day(): int
    {
        return 3;
    }

    private static function countMaximumJoltage(int $length): void
    {
        $count = 0;

        foreach (self::$input as $bank) {
            $count += self::maximumJoltage($bank, $length);
        }

        self::result($count);
    }

    private static function maximumJoltage(string $bank, int $length): int
    {
        $skip = strlen($bank) - $length;

        if ($skip < 0) {
            return intval(str_pad($bank, $length, '0'));
        }

        $stack = [];

        foreach (str_split($bank) as $battery) {
            while ($skip > 0 && $stack !== [] && end($stack) < $battery) {
                array_pop($stack);
                $skip--;
            }

            $stack[] = $battery;
        }

        return intval(implode('', array_slice($stack, 0, $length)));
    }
}
