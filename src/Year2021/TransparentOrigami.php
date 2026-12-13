<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2021;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class TransparentOrigami extends Task
{
    public static function day(): int
    {
        return 13;
    }

    protected static function parse(string $file): array
    {
        [$points, $instructions] = preg_split('/\R\R/', trim(File::contents($file)));

        $dots = [];

        foreach (preg_split('/\R/', $points) as $line) {
            [$x, $y] = array_map(intval(...), explode(',', trim($line)));

            $dots["$x,$y"] = [$x, $y];
        }

        $folds = [];

        foreach (preg_split('/\R/', $instructions) as $line) {
            preg_match('/([xy])=(\d+)/', $line, $matches);

            $folds[] = [$matches[1] === 'x' ? 0 : 1, (int) $matches[2]];
        }

        return [$dots, $folds];
    }

    protected static function partOne(array $paper): int
    {
        [$dots, $folds] = $paper;

        return count(self::fold($dots, $folds[0]));
    }

    protected static function partTwo(array $paper): string
    {
        [$dots, $folds] = $paper;

        foreach ($folds as $fold) {
            $dots = self::fold($dots, $fold);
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

        return "\n" . implode("\n", $rows);
    }

    private static function fold(array $dots, array $fold): array
    {
        [$axis, $line] = $fold;

        $folded = [];

        foreach ($dots as $point) {
            if ($point[$axis] > $line) {
                $point[$axis] = 2 * $line - $point[$axis];
            }

            $folded["{$point[0]},{$point[1]}"] = $point;
        }

        return $folded;
    }
}
