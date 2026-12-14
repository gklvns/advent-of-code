<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2020;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class OperationOrder extends Task
{
    public static function day(): int
    {
        return 18;
    }

    protected static function parse(string $file): array
    {
        return array_map(
            static function (string $line): array {
                preg_match_all('/\d+|[+*()]/', $line, $matches);

                return $matches[0];
            },
            File::lines($file),
        );
    }

    protected static function partOne(array $expressions): int
    {
        return self::sum($expressions, false);
    }

    protected static function partTwo(array $expressions): int
    {
        return self::sum($expressions, true);
    }

    private static function sum(array $expressions, bool $additionFirst): int
    {
        return array_sum(
            array_map(
                static function (array $tokens) use ($additionFirst): int {
                    $position = 0;

                    return self::expression($tokens, $position, $additionFirst);
                },
                $expressions,
            ),
        );
    }

    private static function expression(array $tokens, int &$position, bool $additionFirst): int
    {
        if ($additionFirst) {
            $value = self::addition($tokens, $position);

            while (($tokens[$position] ?? null) === '*') {
                $position++;

                $value *= self::addition($tokens, $position);
            }

            return $value;
        }

        $value = self::operand($tokens, $position, false);

        while (isset($tokens[$position]) && ($tokens[$position] === '+' || $tokens[$position] === '*')) {
            $operator = $tokens[$position++];
            $operand  = self::operand($tokens, $position, false);
            $value    = $operator === '+' ? $value + $operand : $value * $operand;
        }

        return $value;
    }

    private static function addition(array $tokens, int &$position): int
    {
        $value = self::operand($tokens, $position, true);

        while (($tokens[$position] ?? null) === '+') {
            $position++;

            $value += self::operand($tokens, $position, true);
        }

        return $value;
    }

    private static function operand(array $tokens, int &$position, bool $additionFirst): int
    {
        if ($tokens[$position] !== '(') {
            return (int) $tokens[$position++];
        }

        $position++;

        $value = self::expression($tokens, $position, $additionFirst);

        $position++;

        return $value;
    }
}
