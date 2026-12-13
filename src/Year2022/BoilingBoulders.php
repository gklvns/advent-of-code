<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2022;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class BoilingBoulders extends Task
{
    private const array DIRECTIONS = [[1, 0, 0], [-1, 0, 0], [0, 1, 0], [0, -1, 0], [0, 0, 1], [0, 0, -1]];

    public static function day(): int
    {
        return 18;
    }

    protected static function parse(string $file): array
    {
        $cubes = [];

        foreach (File::lines($file) as $line) {
            $cubes[trim($line)] = array_map(intval(...), explode(',', trim($line)));
        }

        return $cubes;
    }

    protected static function partOne(array $cubes): int
    {
        return self::measure($cubes)[0];
    }

    protected static function partTwo(array $cubes): int
    {
        return self::measure($cubes)[1];
    }

    private static function measure(array $cubes): array
    {
        $min = min(array_merge(...array_values($cubes))) - 1;
        $max = max(array_merge(...array_values($cubes))) + 1;

        $surface  = 0;
        $exterior = 0;
        $outside  = ["$min,$min,$min" => true];
        $queue    = [[$min, $min, $min]];

        for ($i = 0; $i < count($queue); $i++) {
            [$x, $y, $z] = $queue[$i];

            foreach (self::DIRECTIONS as [$dx, $dy, $dz]) {
                $nx  = $x + $dx;
                $ny  = $y + $dy;
                $nz  = $z + $dz;
                $key = "$nx,$ny,$nz";

                if (min($nx, $ny, $nz) < $min || max($nx, $ny, $nz) > $max || isset($cubes[$key]) || isset($outside[$key])) {
                    continue;
                }

                $outside[$key] = true;
                $queue[]       = [$nx, $ny, $nz];
            }
        }

        foreach ($cubes as [$x, $y, $z]) {
            foreach (self::DIRECTIONS as [$dx, $dy, $dz]) {
                $key = ($x + $dx) . ',' . ($y + $dy) . ',' . ($z + $dz);

                $surface  += isset($cubes[$key]) ? 0 : 1;
                $exterior += isset($outside[$key]) ? 1 : 0;
            }
        }

        return [$surface, $exterior];
    }
}
