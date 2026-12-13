<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2023;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class NeverTellMeTheOdds extends Task
{
    private const int   EXAMPLE_HAILSTONES = 5;
    private const array EXAMPLE_AREA       = [7, 27];
    private const array INPUT_AREA         = [200000000000000, 400000000000000];
    private const int   SCALE              = 40;

    public static function day(): int
    {
        return 24;
    }

    protected static function parse(string $file): array
    {
        return array_map(
            static function (string $line): array {
                preg_match_all('/-?\d+/', $line, $matches);

                return array_map(intval(...), $matches[0]);
            },
            File::lines($file),
        );
    }

    protected static function partOne(array $hailstones): int
    {
        $area = count($hailstones) === self::EXAMPLE_HAILSTONES ? self::EXAMPLE_AREA : self::INPUT_AREA;

        return self::countCrossings($hailstones, $area);
    }

    protected static function partTwo(array $hailstones): string
    {
        return self::sumRockPosition($hailstones);
    }

    private static function countCrossings(array $hailstones, array $area): int
    {
        $count = 0;

        foreach ($hailstones as $i => [$x1, $y1, , $vx1, $vy1]) {
            foreach (array_slice($hailstones, $i + 1) as [$x2, $y2, , $vx2, $vy2]) {
                $determinant = $vx1 * $vy2 - $vy1 * $vx2;

                if ($determinant === 0) {
                    continue;
                }

                $dx = $x2 - $x1;
                $dy = $y2 - $y1;
                $t1 = ($dx * $vy2 - $dy * $vx2) / $determinant;
                $t2 = ($dx * $vy1 - $dy * $vx1) / $determinant;

                if ($t1 < 0 || $t2 < 0) {
                    continue;
                }

                $x = $x1 + $vx1 * $t1;
                $y = $y1 + $vy1 * $t1;

                if ($x >= $area[0] && $x <= $area[1] && $y >= $area[0] && $y <= $area[1]) {
                    $count++;
                }
            }
        }

        return $count;
    }

    private static function sumRockPosition(array $hailstones): string
    {
        $rows = [];

        foreach ([1, 2] as $other) {
            [$px, $py, $pz, $vx, $vy, $vz] = $hailstones[0];
            [$qx, $qy, $qz, $wx, $wy, $wz] = $hailstones[$other];

            [$ax, $ay, $az] = [$px - $qx, $py - $qy, $pz - $qz];
            [$bx, $by, $bz] = [$vx - $wx, $vy - $wy, $vz - $wz];

            $cx = ($py * $vz - $pz * $vy) - ($qy * $wz - $qz * $wy);
            $cy = ($pz * $vx - $px * $vz) - ($qz * $wx - $qx * $wz);
            $cz = ($px * $vy - $py * $vx) - ($qx * $wy - $qy * $wx);

            $rows[] = [0, $bz, -$by, 0, -$az, $ay, $cx];
            $rows[] = [-$bz, 0, $bx, $az, 0, -$ax, $cy];
            $rows[] = [$by, -$bx, 0, -$ay, $ax, 0, $cz];
        }

        $rows = array_map(
            static fn (array $row): array => array_map(static fn (int $value): string => (string) $value, $row),
            $rows,
        );

        for ($column = 0; $column < 6; $column++) {
            $pivot = $column;

            for ($row = $column + 1; $row < 6; $row++) {
                if (bccomp(ltrim($rows[$row][$column], '-'), ltrim($rows[$pivot][$column], '-'), self::SCALE) > 0) {
                    $pivot = $row;
                }
            }

            [$rows[$column], $rows[$pivot]] = [$rows[$pivot], $rows[$column]];

            for ($row = 0; $row < 6; $row++) {
                if ($row === $column || bccomp($rows[$row][$column], '0', self::SCALE) === 0) {
                    continue;
                }

                $factor = bcdiv($rows[$row][$column], $rows[$column][$column], self::SCALE);

                for ($k = $column; $k < 7; $k++) {
                    $rows[$row][$k] = bcsub(
                        $rows[$row][$k],
                        bcmul($factor, $rows[$column][$k], self::SCALE),
                        self::SCALE,
                    );
                }
            }
        }

        $sum = '0';

        for ($i = 0; $i < 3; $i++) {
            $value = bcdiv($rows[$i][6], $rows[$i][$i], self::SCALE);
            $sum   = bcadd(
                $sum,
                bccomp($value, '0', self::SCALE) < 0
                    ? bcsub($value, '0.5', self::SCALE)
                    : bcadd($value, '0.5', self::SCALE),
            );
        }

        return $sum;
    }
}
