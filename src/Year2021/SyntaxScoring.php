<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2021;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class SyntaxScoring extends Task
{
    private const array PAIRS = [')' => '(', ']' => '[', '}' => '{', '>' => '<'];

    private const array ERROR_POINTS = [')' => 3, ']' => 57, '}' => 1197, '>' => 25137];

    private const array COMPLETION_POINTS = ['(' => 1, '[' => 2, '{' => 3, '<' => 4];

    public static function day(): int
    {
        return 10;
    }

    protected static function parse(string $file): array
    {
        return array_map(trim(...), File::lines($file));
    }

    protected static function partOne(array $lines): int
    {
        return self::score($lines)[0];
    }

    protected static function partTwo(array $lines): int
    {
        $completions = self::score($lines)[1];

        sort($completions);

        return $completions[intdiv(count($completions), 2)];
    }

    private static function score(array $lines): array
    {
        $errors      = 0;
        $completions = [];

        foreach ($lines as $line) {
            $stack = [];

            foreach (str_split($line) as $char) {
                if (!isset(self::PAIRS[$char])) {
                    $stack[] = $char;

                    continue;
                }

                if (array_pop($stack) !== self::PAIRS[$char]) {
                    $errors += self::ERROR_POINTS[$char];

                    continue 2;
                }
            }

            $score = 0;

            foreach (array_reverse($stack) as $char) {
                $score = $score * 5 + self::COMPLETION_POINTS[$char];
            }

            $completions[] = $score;
        }

        return [$errors, $completions];
    }
}
