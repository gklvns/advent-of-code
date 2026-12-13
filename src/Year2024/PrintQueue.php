<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2024;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class PrintQueue extends Task
{
    private static array $before  = [];
    private static array $updates = [];

    public static function run(string $file): void
    {
        self::$before  = [];
        self::$updates = [];

        foreach (File::lines($file) as $line) {
            $line = trim($line);

            if (str_contains($line, '|')) {
                [$first, $second] = array_map(intval(...), explode('|', $line));

                self::$before[$first][$second] = true;
            } else {
                self::$updates[] = array_map(intval(...), explode(',', $line));
            }
        }

        self::sumMiddlePages(true);
        self::sumMiddlePages(false);
    }

    public static function day(): int
    {
        return 5;
    }

    private static function sumMiddlePages(bool $ordered): void
    {
        $sum = 0;

        foreach (self::$updates as $update) {
            $sorted = $update;

            usort($sorted, self::compare(...));

            if (($sorted === $update) === $ordered) {
                $sum += $sorted[intdiv(count($sorted), 2)];
            }
        }

        self::result($sum);
    }

    private static function compare(int $a, int $b): int
    {
        return isset(self::$before[$a][$b]) ? -1 : (isset(self::$before[$b][$a]) ? 1 : 0);
    }
}
