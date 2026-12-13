<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2021;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class SeaCucumber extends Task
{
    public static function day(): int
    {
        return 25;
    }

    protected static function parse(string $file): array
    {
        return array_map(trim(...), File::lines($file));
    }

    protected static function partOne(array $grid): int
    {
        $height = count($grid);
        $width  = strlen($grid[0]);

        for ($step = 1; ; $step++) {
            $moved = false;
            $next  = $grid;

            foreach ($grid as $y => $row) {
                foreach (str_split($row) as $x => $char) {
                    $target = ($x + 1) % $width;

                    if ($char === '>' && $row[$target] === '.') {
                        $next[$y][$x]      = '.';
                        $next[$y][$target] = '>';
                        $moved             = true;
                    }
                }
            }

            $grid = $next;

            foreach ($grid as $y => $row) {
                foreach (str_split($row) as $x => $char) {
                    $target = ($y + 1) % $height;

                    if ($char === 'v' && $grid[$target][$x] === '.') {
                        $next[$y][$x]      = '.';
                        $next[$target][$x] = 'v';
                        $moved             = true;
                    }
                }
            }

            $grid = $next;

            if (!$moved) {
                return $step;
            }
        }
    }
}
