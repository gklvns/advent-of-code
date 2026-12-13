<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2023;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class Scratchcards extends Task
{
    public static function day(): int
    {
        return 4;
    }

    protected static function parse(string $file): array
    {
        return array_map(
            static function (string $line): int {
                [$winning, $own] = array_map(
                    static fn (string $numbers): array => preg_split('/\s+/', trim($numbers)),
                    explode('|', explode(':', $line)[1]),
                );

                return count(array_intersect($winning, $own));
            },
            File::lines($file),
        );
    }

    protected static function partOne(array $matches): int
    {
        return array_sum(array_map(static fn (int $count): int => $count > 0 ? 1 << $count - 1 : 0, $matches));
    }

    protected static function partTwo(array $matches): int
    {
        $copies = array_fill(0, count($matches), 1);

        foreach ($matches as $card => $count) {
            for ($next = $card + 1; $next <= $card + $count && $next < count($matches); $next++) {
                $copies[$next] += $copies[$card];
            }
        }

        return array_sum($copies);
    }
}
