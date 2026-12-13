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

    public static function run(string $file): void
    {
        $errors      = 0;
        $completions = [];

        foreach (File::lines($file) as $line) {
            $stack = [];

            foreach (str_split(trim($line)) as $char) {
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

        sort($completions);

        self::result($errors);
        self::result($completions[intdiv(count($completions), 2)]);
    }

    public static function day(): int
    {
        return 10;
    }
}
