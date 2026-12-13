<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2022;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class RegolithReservoir extends Task
{
    private const int SOURCE_X = 500;

    public static function run(string $file): void
    {
        $blocked = [];
        $lowest  = 0;

        foreach (File::lines($file) as $line) {
            preg_match_all('/(\d+),(\d+)/', $line, $matches, PREG_SET_ORDER);

            for ($i = 1; $i < count($matches); $i++) {
                [, $x1, $y1] = array_map(intval(...), $matches[$i - 1]);
                [, $x2, $y2] = array_map(intval(...), $matches[$i]);

                for ($x = min($x1, $x2); $x <= max($x1, $x2); $x++) {
                    for ($y = min($y1, $y2); $y <= max($y1, $y2); $y++) {
                        $blocked["$x,$y"] = true;
                        $lowest           = max($lowest, $y);
                    }
                }
            }
        }

        $floor = $lowest + 1;
        $path  = [[self::SOURCE_X, 0]];
        $count = 0;
        $abyss = null;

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

        self::result($abyss);
        self::result($count);
    }

    public static function day(): int
    {
        return 14;
    }
}
