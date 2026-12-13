<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2024;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class ClawContraption extends Task
{
    private const int OFFSET  = 10000000000000;
    private const int A_PRICE = 3;
    private const int B_PRICE = 1;

    private static array $machines = [];

    public static function run(string $file): void
    {
        preg_match_all('/\d+/', File::contents($file), $matches);

        self::$machines = array_chunk(array_map(intval(...), $matches[0]), 6);

        self::sumTokens(0);
        self::sumTokens(self::OFFSET);
    }

    public static function day(): int
    {
        return 13;
    }

    private static function sumTokens(int $offset): void
    {
        $tokens = 0;

        foreach (self::$machines as [$ax, $ay, $bx, $by, $px, $py]) {
            $px += $offset;
            $py += $offset;

            $determinant = $ax * $by - $ay * $bx;

            if ($determinant === 0) {
                continue;
            }

            $a = $px * $by - $py * $bx;
            $b = $ax * $py - $ay * $px;

            if ($a % $determinant !== 0 || $b % $determinant !== 0) {
                continue;
            }

            $a = intdiv($a, $determinant);
            $b = intdiv($b, $determinant);

            if ($a >= 0 && $b >= 0) {
                $tokens += $a * self::A_PRICE + $b * self::B_PRICE;
            }
        }

        self::result($tokens);
    }
}
