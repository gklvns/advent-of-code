<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2026;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class FoggyForest extends Task
{
    private const string TREE    = '#';
    private const int    CORNERS = 4;

    private static int $squares = 0;

    private static int $alignedSquares = 0;

    public static function run(string $file): void
    {
        $trees = [];
        $map   = [];

        foreach (File::lines($file) as $y => $row) {
            foreach (str_split($row) as $x => $cell) {
                if ($cell === self::TREE) {
                    $trees[]     = [$x, $y];
                    $map[$y][$x] = true;
                }
            }
        }

        self::countSquares($trees, $map);

        self::result(self::$alignedSquares);
        self::result(self::$squares);
    }

    public static function day(): int
    {
        return 3;
    }

    private static function countSquares(array $trees, array $map): void
    {
        $squares = $aligned = 0;

        foreach ($trees as [$x1, $y1]) {
            foreach ($trees as [$x2, $y2]) {
                $dx = $x2 - $x1;
                $dy = $y2 - $y1;

                if ($dx === 0 && $dy === 0) {
                    continue;
                }

                if (!isset($map[$y1 + $dx][$x1 - $dy]) || !isset($map[$y2 + $dx][$x2 - $dy])) {
                    continue;
                }

                $squares++;

                if ($dx === 0 || $dy === 0) {
                    $aligned++;
                }
            }
        }

        self::$squares        = intdiv($squares, self::CORNERS);
        self::$alignedSquares = intdiv($aligned, self::CORNERS);
    }
}
