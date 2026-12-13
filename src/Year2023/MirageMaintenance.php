<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2023;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class MirageMaintenance extends Task
{
    public static function run(string $file): void
    {
        $next     = 0;
        $previous = 0;

        foreach (File::lines($file) as $line) {
            $values = array_map(intval(...), preg_split('/\s+/', trim($line)));

            $next     += self::extrapolate($values);
            $previous += self::extrapolate(array_reverse($values));
        }

        self::result($next);
        self::result($previous);
    }

    public static function day(): int
    {
        return 9;
    }

    private static function extrapolate(array $values): int
    {
        $sum = 0;

        while (array_any($values, static fn (int $value): bool => $value !== 0)) {
            $sum    += end($values);
            $values = array_map(static fn (int $a, int $b): int => $b - $a,
                array_slice($values, 0, -1),
                array_slice($values, 1));
        }

        return $sum;
    }
}
