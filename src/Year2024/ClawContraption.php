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

    public static function day(): int
    {
        return 13;
    }

    protected static function parse(string $file): array
    {
        preg_match_all('/\d+/', File::contents($file), $matches);

        return array_chunk(array_map(intval(...), $matches[0]), 6);
    }

    protected static function partOne(array $machines): int
    {
        return self::sumTokens($machines, 0);
    }

    protected static function partTwo(array $machines): int
    {
        return self::sumTokens($machines, self::OFFSET);
    }

    private static function sumTokens(array $machines, int $offset): int
    {
        $tokens = 0;

        foreach ($machines as [$ax, $ay, $bx, $by, $px, $py]) {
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

        return $tokens;
    }
}
