<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2021;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class Snailfish extends Task
{
    private const int EXPLODE_DEPTH = 5;
    private const int SPLIT_VALUE   = 10;

    public static function day(): int
    {
        return 18;
    }

    protected static function parse(string $file): array
    {
        return array_map(self::tokenize(...), File::lines($file));
    }

    protected static function partOne(array $numbers): int
    {
        return self::magnitude(array_reduce(array_slice($numbers, 1), self::add(...), $numbers[0]));
    }

    protected static function partTwo(array $numbers): int
    {
        $largest = 0;

        foreach ($numbers as $i => $a) {
            foreach ($numbers as $j => $b) {
                if ($i !== $j) {
                    $largest = max($largest, self::magnitude(self::add($a, $b)));
                }
            }
        }

        return $largest;
    }

    private static function tokenize(string $line): array
    {
        $tokens = [];
        $depth  = 0;

        foreach (str_split(trim($line)) as $char) {
            if ($char === '[') {
                $depth++;
            } elseif ($char === ']') {
                $depth--;
            } elseif ($char !== ',') {
                $tokens[] = [(int) $char, $depth];
            }
        }

        return $tokens;
    }

    private static function add(array $a, array $b): array
    {
        $tokens = array_map(static fn (array $token): array => [$token[0], $token[1] + 1], [...$a, ...$b]);

        do {
            $reduced = self::explode($tokens) || self::split($tokens);
        } while ($reduced);

        return $tokens;
    }

    private static function explode(array &$tokens): bool
    {
        foreach ($tokens as $i => [$value, $depth]) {
            if ($depth < self::EXPLODE_DEPTH) {
                continue;
            }

            if ($i > 0) {
                $tokens[$i - 1][0] += $value;
            }

            if (isset($tokens[$i + 2])) {
                $tokens[$i + 2][0] += $tokens[$i + 1][0];
            }

            array_splice($tokens, $i, 2, [[0, $depth - 1]]);

            return true;
        }

        return false;
    }

    private static function split(array &$tokens): bool
    {
        foreach ($tokens as $i => [$value, $depth]) {
            if ($value >= self::SPLIT_VALUE) {
                array_splice($tokens, $i, 1, [[intdiv($value, 2), $depth + 1], [$value - intdiv($value, 2), $depth + 1]]);

                return true;
            }
        }

        return false;
    }

    private static function magnitude(array $tokens): int
    {
        while (count($tokens) > 1) {
            $deepest = max(array_column($tokens, 1));

            foreach ($tokens as $i => [, $depth]) {
                if ($depth === $deepest) {
                    array_splice($tokens, $i, 2, [[3 * $tokens[$i][0] + 2 * $tokens[$i + 1][0], $deepest - 1]]);

                    break;
                }
            }
        }

        return $tokens[0][0];
    }
}
