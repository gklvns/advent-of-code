<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2021;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class TransparentOrigami extends Task
{
    public static function run(string $file): void
    {
        [$points, $folds] = preg_split('/\R\R/', trim(File::contents($file)));

        $dots = [];

        foreach (preg_split('/\R/', $points) as $line) {
            [$x, $y] = array_map(intval(...), explode(',', trim($line)));

            $dots["$x,$y"] = [$x, $y];
        }

        $first = true;

        foreach (preg_split('/\R/', $folds) as $line) {
            preg_match('/([xy])=(\d+)/', $line, $matches);

            $axis   = $matches[1] === 'x' ? 0 : 1;
            $folded = [];

            foreach ($dots as [$x, $y]) {
                $point = [$x, $y];

                if ($point[$axis] > (int) $matches[2]) {
                    $point[$axis] = 2 * (int) $matches[2] - $point[$axis];
                }

                $folded["{$point[0]},{$point[1]}"] = $point;
            }

            $dots = $folded;

            if ($first) {
                self::result(count($dots));

                $first = false;
            }
        }

        $width  = max(array_column($dots, 0));
        $height = max(array_column($dots, 1));
        $rows   = [];

        for ($y = 0; $y <= $height; $y++) {
            $row = '';

            for ($x = 0; $x <= $width; $x++) {
                $row .= isset($dots["$x,$y"]) ? '#' : ' ';
            }

            $rows[] = rtrim($row);
        }

        self::result("\n" . implode("\n", $rows));
    }

    public static function day(): int
    {
        return 13;
    }
}
