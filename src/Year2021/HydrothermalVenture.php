<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2021;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class HydrothermalVenture extends Task
{
    public static function run(string $file): void
    {
        $straight = [];
        $all      = [];

        foreach (File::lines($file) as $line) {
            preg_match_all('/\d+/', $line, $matches);

            [$x1, $y1, $x2, $y2] = array_map(intval(...), $matches[0]);

            $dx    = $x2 <=> $x1;
            $dy    = $y2 <=> $y1;
            $steps = max(abs($x2 - $x1), abs($y2 - $y1));

            for ($i = 0; $i <= $steps; $i++) {
                $cell = ($y1 + $dy * $i) * 1000 + $x1 + $dx * $i;

                $all[$cell] = ($all[$cell] ?? 0) + 1;

                if ($dx === 0 || $dy === 0) {
                    $straight[$cell] = ($straight[$cell] ?? 0) + 1;
                }
            }
        }

        self::result(count(array_filter($straight, static fn (int $lines): bool => $lines > 1)));
        self::result(count(array_filter($all, static fn (int $lines): bool => $lines > 1)));
    }

    public static function day(): int
    {
        return 5;
    }
}
