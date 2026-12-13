<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2023;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class ALongWalk extends Task
{
    private const array DIRECTIONS = ['^' => [-1, 0], '>' => [0, 1], 'v' => [1, 0], '<' => [0, -1]];

    private static array $edges = [];
    private static int   $end   = 0;

    public static function run(string $file): void
    {
        $grid = array_map(trim(...), File::lines($file));

        self::result(self::longestHike($grid, true));
        self::result(self::longestHike($grid, false));
    }

    public static function day(): int
    {
        return 23;
    }

    private static function longestHike(array $grid, bool $slopes): int
    {
        $height = count($grid);
        $start  = strpos($grid[0], '.');
        $goal   = strpos($grid[$height - 1], '.');

        $nodes = ["0,$start" => 0, ($height - 1) . ",$goal" => 1];

        foreach ($grid as $y => $row) {
            foreach (str_split($row) as $x => $char) {
                if ($char === '#') {
                    continue;
                }

                $open = 0;

                foreach (self::DIRECTIONS as [$dy, $dx]) {
                    $open += ($grid[$y + $dy][$x + $dx] ?? '#') === '#' ? 0 : 1;
                }

                if ($open > 2 && !isset($nodes["$y,$x"])) {
                    $nodes["$y,$x"] = count($nodes);
                }
            }
        }

        self::$edges = array_fill(0, count($nodes), []);
        self::$end   = 1;

        foreach ($nodes as $key => $index) {
            [$sy, $sx] = array_map(intval(...), explode(',', $key));

            foreach (self::DIRECTIONS as [$dy, $dx]) {
                $y        = $sy;
                $x        = $sx;
                $previous = null;
                $steps    = 0;
                $nextY    = $y + $dy;
                $nextX    = $x + $dx;

                while (true) {
                    $char = $grid[$nextY][$nextX] ?? '#';

                    if ($char === '#' || ($slopes && $steps === 0 && $grid[$y][$x] !== '.' && self::DIRECTIONS[$grid[$y][$x]] !== [
                                $dy,
                                $dx,
                            ])) {
                        break;
                    }

                    $previous = [$y, $x];
                    $y        = $nextY;
                    $x        = $nextX;
                    $steps++;

                    if (isset($nodes["$y,$x"])) {
                        self::$edges[$index][$nodes["$y,$x"]] = max(self::$edges[$index][$nodes["$y,$x"]] ?? 0, $steps);

                        break;
                    }

                    $moved = false;

                    foreach (self::DIRECTIONS as $symbol => [$ey, $ex]) {
                        $candidate = [$y + $ey, $x + $ex];

                        if ($candidate === $previous || ($grid[$candidate[0]][$candidate[1]] ?? '#') === '#') {
                            continue;
                        }

                        if ($slopes && $grid[$y][$x] !== '.' && $grid[$y][$x] !== $symbol) {
                            continue;
                        }

                        [$nextY, $nextX] = $candidate;

                        $moved = true;

                        break;
                    }

                    if (!$moved) {
                        break;
                    }
                }
            }
        }

        return self::search(0, 1);
    }

    private static function search(int $node, int $visited): int
    {
        if ($node === self::$end) {
            return 0;
        }

        $best = PHP_INT_MIN;

        foreach (self::$edges[$node] as $next => $distance) {
            if (($visited & (1 << $next)) === 0) {
                $best = max($best, $distance + self::search($next, $visited | (1 << $next)));
            }
        }

        return $best;
    }
}
