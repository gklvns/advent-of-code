<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2024;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class PrintQueue extends Task
{
    public static function day(): int
    {
        return 5;
    }

    protected static function parse(string $file): array
    {
        $before  = [];
        $updates = [];

        foreach (File::lines($file) as $line) {
            $line = trim($line);

            if (str_contains($line, '|')) {
                [$first, $second] = array_map(intval(...), explode('|', $line));

                $before[$first][$second] = true;
            } else {
                $updates[] = array_map(intval(...), explode(',', $line));
            }
        }

        return [$before, $updates];
    }

    protected static function partOne(array $input): int
    {
        return self::sumMiddlePages($input, true);
    }

    protected static function partTwo(array $input): int
    {
        return self::sumMiddlePages($input, false);
    }

    private static function sumMiddlePages(array $input, bool $ordered): int
    {
        [$before, $updates] = $input;

        $sum = 0;

        foreach ($updates as $update) {
            $sorted = $update;

            usort($sorted, static fn (int $a, int $b): int => self::compare($before, $a, $b));

            if (($sorted === $update) === $ordered) {
                $sum += $sorted[intdiv(count($sorted), 2)];
            }
        }

        return $sum;
    }

    private static function compare(array $before, int $a, int $b): int
    {
        return isset($before[$a][$b]) ? -1 : (isset($before[$b][$a]) ? 1 : 0);
    }
}
