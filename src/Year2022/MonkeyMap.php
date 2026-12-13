<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2022;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class MonkeyMap extends Task
{
    private const array STEPS = [[0, 1], [1, 0], [0, -1], [-1, 0]];

    private const int FACES         = 6;
    private const int ROW_WEIGHT    = 1000;
    private const int COLUMN_WEIGHT = 4;

    public static function day(): int
    {
        return 22;
    }

    protected static function parse(string $file): array
    {
        [$map, $path] = preg_split('/\R\R/', rtrim(File::contents($file)));

        $grid  = array_map(rtrim(...), preg_split('/\R/', $map));
        $tiles = 0;

        foreach ($grid as $row) {
            $tiles += strlen(str_replace(' ', '', $row));
        }

        $size = (int) sqrt($tiles / self::FACES);

        preg_match_all('/\d+|[LR]/', $path, $matches);

        return [['grid' => $grid, 'size' => $size, 'faces' => self::mapFaces($grid, $size)], $matches[0]];
    }

    protected static function partOne(array $input): int
    {
        [$board, $instructions] = $input;

        return self::walk($board, $instructions, false);
    }

    protected static function partTwo(array $input): int
    {
        [$board, $instructions] = $input;

        return self::walk($board, $instructions, true);
    }

    private static function tile(array $grid, int $y, int $x): string
    {
        return $y < 0 || $x < 0 ? ' ' : $grid[$y][$x] ?? ' ';
    }

    private static function mapFaces(array $grid, int $size): array
    {
        $start  = [0, intdiv(strpos($grid[0], '.'), $size)];
        $origin = [[0, 0, 1], [1, 0, 0], [0, 1, 0]];

        $faces = ["{$start[0]},{$start[1]}" => $origin];
        $queue = [$start];

        for ($i = 0; $i < count($queue); $i++) {
            [$fy, $fx] = $queue[$i];
            [$normal, $right, $down] = $faces["$fy,$fx"];

            $neighbours = [
                [$fy, $fx + 1, [$right, self::negate($normal), $down]],
                [$fy, $fx - 1, [self::negate($right), $normal, $down]],
                [$fy + 1, $fx, [$down, $right, self::negate($normal)]],
                [$fy - 1, $fx, [self::negate($down), $right, $normal]],
            ];

            foreach ($neighbours as [$ny, $nx, $orientation]) {
                if ($ny < 0 || $nx < 0 || isset($faces["$ny,$nx"]) || self::tile($grid, $ny * $size, $nx * $size) === ' ') {
                    continue;
                }

                $faces["$ny,$nx"] = $orientation;
                $queue[]          = [$ny, $nx];
            }
        }

        return $faces;
    }

    private static function negate(array $vector): array
    {
        return [-$vector[0], -$vector[1], -$vector[2]];
    }

    private static function dot(array $a, array $b): int
    {
        return $a[0] * $b[0] + $a[1] * $b[1] + $a[2] * $b[2];
    }

    private static function walk(array $board, array $instructions, bool $cube): int
    {
        $y      = 0;
        $x      = strpos($board['grid'][0], '.');
        $facing = 0;

        foreach ($instructions as $instruction) {
            if ($instruction === 'L' || $instruction === 'R') {
                $facing = ($facing + ($instruction === 'R' ? 1 : 3)) % 4;

                continue;
            }

            for ($step = 0; $step < (int) $instruction; $step++) {
                [$ny, $nx, $nextFacing] = $cube ? self::cubeStep($board, $y, $x, $facing) : self::flatStep($board['grid'], $y, $x, $facing);

                if (self::tile($board['grid'], $ny, $nx) === '#') {
                    break;
                }

                [$y, $x, $facing] = [$ny, $nx, $nextFacing];
            }
        }

        return self::ROW_WEIGHT * ($y + 1) + self::COLUMN_WEIGHT * ($x + 1) + $facing;
    }

    private static function flatStep(array $grid, int $y, int $x, int $facing): array
    {
        [$dy, $dx] = self::STEPS[$facing];

        $ny = $y + $dy;
        $nx = $x + $dx;

        if (self::tile($grid, $ny, $nx) === ' ') {
            $ny = $y;
            $nx = $x;

            while (self::tile($grid, $ny - $dy, $nx - $dx) !== ' ') {
                $ny -= $dy;
                $nx -= $dx;
            }
        }

        return [$ny, $nx, $facing];
    }

    private static function cubeStep(array $board, int $y, int $x, int $facing): array
    {
        ['grid' => $grid, 'size' => $size, 'faces' => $faces] = $board;

        [$dy, $dx] = self::STEPS[$facing];

        $ny = $y + $dy;
        $nx = $x + $dx;

        if (self::tile($grid, $ny, $nx) !== ' ') {
            return [$ny, $nx, $facing];
        }

        [$normal, $right, $down] = $faces[intdiv($y, $size) . ',' . intdiv($x, $size)];

        $a = 2 * ($x % $size) - ($size - 1);
        $b = 2 * ($y % $size) - ($size - 1);

        $position = [
            $right[0] * $a + $down[0] * $b + $normal[0] * $size,
            $right[1] * $a + $down[1] * $b + $normal[1] * $size,
            $right[2] * $a + $down[2] * $b + $normal[2] * $size,
        ];

        $movement = match ($facing) {
            0 => $right,
            1 => $down,
            2 => self::negate($right),
            default => self::negate($down),
        };

        $target = [
            $position[0] + $movement[0] - $normal[0],
            $position[1] + $movement[1] - $normal[1],
            $position[2] + $movement[2] - $normal[2],
        ];

        foreach ($faces as $key => [$faceNormal, $faceRight, $faceDown]) {
            if ($faceNormal !== $movement) {
                continue;
            }

            [$fy, $fx] = array_map(intval(...), explode(',', $key));

            $nextFacing = match (self::negate($normal)) {
                $faceRight => 0,
                $faceDown => 1,
                self::negate($faceRight) => 2,
                default => 3,
            };

            $u = intdiv(self::dot($target, $faceRight) + $size - 1, 2);
            $v = intdiv(self::dot($target, $faceDown) + $size - 1, 2);

            return [$fy * $size + $v, $fx * $size + $u, $nextFacing];
        }

        return [$y, $x, $facing];
    }
}
