<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2025;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class MovieTheater extends Task
{
    private static array $tiles = [];

    public static function run(string $file): void
    {
        self::$tiles = array_map(
            static fn (string $line) => array_map(intval(...), explode(',', $line)),
            File::lines($file),
        );

        self::findLargestRectangle();
        self::findLargestValidRectangle();
    }

    public static function day(): int
    {
        return 9;
    }

    private static function findLargestRectangle(): void
    {
        $area = 0;

        foreach (self::$tiles as [$x, $y]) {
            foreach (self::$tiles as [$candidateX, $candidateY]) {
                if ($candidateX === $x || $candidateY === $y) {
                    continue;
                }

                $area = max($area, abs($candidateX - $x + 1) * abs($candidateY - $y + 1));
            }
        }

        self::result($area);
    }

    private static function findLargestValidRectangle(): void
    {
        $count = count(self::$tiles);

        $edges = [];
        for ($i = 0; $i < $count; $i++) {
            $j = ($i + 1) % $count;

            $direction = self::$tiles[$i][0] === self::$tiles[$j][0] ? 0 : 1;
            $other     = 1 - $direction;

            $edges[] = [
                $direction,
                self::$tiles[$i][$direction],
                min(self::$tiles[$i][$other], self::$tiles[$j][$other]),
                max(self::$tiles[$i][$other], self::$tiles[$j][$other]),
            ];
        }

        $areas = $first = $second = [];
        for ($i = 0; $i < $count - 1; $i++) {
            [$ix, $iy] = self::$tiles[$i];

            for ($j = $i + 1; $j < $count; $j++) {
                [$jx, $jy] = self::$tiles[$j];

                $areas[]  = (abs($ix - $jx) + 1) * (abs($iy - $jy) + 1);
                $first[]  = $i;
                $second[] = $j;
            }
        }

        array_multisort($areas, SORT_DESC, $first, $second);

        $verticals = $horizontals = [];
        foreach ($edges as [$direction, $position, $from, $to]) {
            if ($direction === 0) {
                $verticals[] = [$position, $from, $to];
            } else {
                $horizontals[] = [$position, $from, $to];
            }
        }

        $area = 0;

        foreach ($areas as $pair => $pairArea) {
            [$ix, $iy] = self::$tiles[$first[$pair]];
            [$jx, $jy] = self::$tiles[$second[$pair]];

            $minX = min($ix, $jx);
            $maxX = max($ix, $jx);
            $minY = min($iy, $jy);
            $maxY = max($iy, $jy);

            foreach ($verticals as [$x, $from, $to]) {
                if ($x > $minX && $x < $maxX && $from < $maxY && $to > $minY) {
                    continue 2;
                }
            }

            foreach ($horizontals as [$y, $from, $to]) {
                if ($y > $minY && $y < $maxY && $from < $maxX && $to > $minX) {
                    continue 2;
                }
            }

            $area = $pairArea;
            break;
        }

        self::result($area);
    }
}
