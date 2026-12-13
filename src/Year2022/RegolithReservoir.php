<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2022;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class RegolithReservoir extends Task
{
    private const int SOURCE_X = 500;

    public static function day(): int
    {
        return 14;
    }

    protected static function parse(string $file): array
    {
        $blocked = [];

        foreach (File::lines($file) as $line) {
            preg_match_all('/(\d+),(\d+)/', $line, $matches, PREG_SET_ORDER);

            for ($i = 1; $i < count($matches); $i++) {
                [, $x1, $y1] = array_map(intval(...), $matches[$i - 1]);
                [, $x2, $y2] = array_map(intval(...), $matches[$i]);

                for ($x = min($x1, $x2); $x <= max($x1, $x2); $x++) {
                    for ($y = min($y1, $y2); $y <= max($y1, $y2); $y++) {
                        $blocked["$x,$y"] = true;
                    }
                }
            }
        }

        return $blocked;
    }

    protected static function partOne(array $blocked): int
    {
        return self::pour($blocked)[0];
    }

    protected static function partTwo(array $blocked): int
    {
        return self::pour($blocked)[1];
    }

    private static function pour(array $blocked): array
    {
        $lowest = max(array_map(static fn (string $cell): int => (int) explode(',', $cell)[1], array_keys($blocked)));
        $floor  = $lowest + 1;
        $path   = [[self::SOURCE_X, 0]];
        $count  = 0;
        $abyss  = null;

        while ($path !== []) {
            [$x, $y] = end($path);

            $next = null;

            if ($y < $floor) {
                foreach ([0, -1, 1] as $dx) {
                    if (!isset($blocked[($x + $dx) . ',' . ($y + 1)])) {
                        $next = [$x + $dx, $y + 1];

                        break;
                    }
                }
            }

            if ($next !== null) {
                $path[] = $next;

                continue;
            }

            if ($y === $floor && $abyss === null) {
                $abyss = $count;
            }

            $blocked["$x,$y"] = true;
            $count++;

            array_pop($path);
        }

        return [$abyss, $count];
    }
}
