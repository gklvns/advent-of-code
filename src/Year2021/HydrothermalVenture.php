<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2021;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class HydrothermalVenture extends Task
{
    public static function day(): int
    {
        return 5;
    }

    protected static function parse(string $file): array
    {
        return array_map(
            static function (string $line): array {
                preg_match_all('/\d+/', $line, $matches);

                return array_map(intval(...), $matches[0]);
            },
            File::lines($file),
        );
    }

    protected static function partOne(array $lines): int
    {
        return self::countOverlaps($lines, true);
    }

    protected static function partTwo(array $lines): int
    {
        return self::countOverlaps($lines, false);
    }

    private static function countOverlaps(array $lines, bool $straightOnly): int
    {
        $covered = [];

        foreach ($lines as [$x1, $y1, $x2, $y2]) {
            $dx = $x2 <=> $x1;
            $dy = $y2 <=> $y1;

            if ($straightOnly && $dx !== 0 && $dy !== 0) {
                continue;
            }

            for ($i = 0, $steps = max(abs($x2 - $x1), abs($y2 - $y1)); $i <= $steps; $i++) {
                $cell = ($y1 + $dy * $i) * 1000 + $x1 + $dx * $i;

                $covered[$cell] = ($covered[$cell] ?? 0) + 1;
            }
        }

        return count(array_filter($covered, static fn (int $lines): bool => $lines > 1));
    }
}
