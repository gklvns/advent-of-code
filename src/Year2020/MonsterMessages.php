<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2020;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class MonsterMessages extends Task
{
    private const array LOOPING_RULES = [
        8 => [[42], [42, 8]],
        11 => [[42, 31], [42, 11, 31]],
    ];

    public static function day(): int
    {
        return 19;
    }

    protected static function parse(string $file): array
    {
        [$ruleBlock, $messageBlock] = preg_split('/\R\R/', trim(File::contents($file)));

        $rules = [];

        foreach (preg_split('/\R/', $ruleBlock) as $line) {
            [$id, $body] = explode(': ', trim($line));

            $rules[(int) $id] = str_contains($body, '"')
                ? trim($body, '"')
                : array_map(
                    static fn (string $option): array => array_map(intval(...), explode(' ', $option)),
                    explode(' | ', $body),
                );
        }

        return [$rules, array_map(trim(...), preg_split('/\R/', $messageBlock))];
    }

    protected static function partOne(array $input): int
    {
        return self::countMatching($input[0], $input[1]);
    }

    protected static function partTwo(array $input): int
    {
        return self::countMatching(self::LOOPING_RULES + $input[0], $input[1]);
    }

    private static function countMatching(array $rules, array $messages): int
    {
        return count(
            array_filter(
                $messages,
                static fn (string $message): bool => in_array(
                    strlen($message),
                    self::match($rules, 0, $message, 0),
                    true,
                ),
            ),
        );
    }

    private static function match(array $rules, int $rule, string $message, int $position): array
    {
        $body = $rules[$rule];

        if (is_string($body)) {
            return substr($message, $position, strlen($body)) === $body ? [$position + strlen($body)] : [];
        }

        $ends = [];

        foreach ($body as $sequence) {
            $positions = [$position];

            foreach ($sequence as $next) {
                $reached = [];

                foreach ($positions as $start) {
                    foreach (self::match($rules, $next, $message, $start) as $end) {
                        $reached[$end] = $end;
                    }
                }

                $positions = array_values($reached);
            }

            foreach ($positions as $end) {
                $ends[$end] = $end;
            }
        }

        return array_values($ends);
    }
}
