<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2023;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class WaitForIt extends Task
{
    public static function day(): int
    {
        return 6;
    }

    protected static function parse(string $file): array
    {
        return array_map(
            static fn (string $line): array => array_map(
                intval(...),
                preg_split('/\s+/', trim(explode(':', $line)[1])),
            ),
            File::lines($file),
        );
    }

    protected static function partOne(array $races): int
    {
        [$times, $distances] = $races;

        return array_product(array_map(self::countWins(...), $times, $distances));
    }

    protected static function partTwo(array $races): int
    {
        [$times, $distances] = $races;

        return self::countWins((int) implode('', $times), (int) implode('', $distances));
    }

    private static function countWins(int $time, int $record): int
    {
        $discriminant = $time * $time - 4 * $record;

        if ($discriminant <= 0) {
            return 0;
        }

        $first = (int) floor(($time - sqrt($discriminant)) / 2);

        while ($first * ($time - $first) <= $record) {
            $first++;
        }

        while (($first - 1) * ($time - $first + 1) > $record) {
            $first--;
        }

        return $time - 2 * $first + 1;
    }
}
