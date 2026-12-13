<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2024;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class GardenGroups extends Task
{
    private const array DIRECTIONS = [[-1, 0], [0, 1], [1, 0], [0, -1]];

    public static function day(): int
    {
        return 12;
    }

    protected static function parse(string $file): array
    {
        return array_map(static fn (string $line): array => str_split(trim($line)), File::lines($file));
    }

    protected static function partOne(array $grid): int
    {
        return array_sum(array_map(static fn (array $region): int => $region[0] * $region[1], self::regions($grid)));
    }

    protected static function partTwo(array $grid): int
    {
        return array_sum(array_map(static fn (array $region): int => $region[0] * $region[2], self::regions($grid)));
    }

    private static function regions(array $grid): array
    {
        $seen    = [];
        $regions = [];

        foreach ($grid as $y => $row) {
            foreach (array_keys($row) as $x) {
                if (!isset($seen[$y][$x])) {
                    $regions[] = self::measure($grid, $y, $x, $seen);
                }
            }
        }

        return $regions;
    }

    private static function measure(array $grid, int $startY, int $startX, array &$seen): array
    {
        $plant     = $grid[$startY][$startX];
        $queue     = [[$startY, $startX]];
        $area      = 0;
        $perimeter = 0;
        $corners   = 0;

        $seen[$startY][$startX] = true;

        while ($queue !== []) {
            [$y, $x] = array_pop($queue);

            $area++;

            foreach (self::DIRECTIONS as $i => [$dy, $dx]) {
                $ny = $y + $dy;
                $nx = $x + $dx;

                if (self::plantAt($grid, $ny, $nx) !== $plant) {
                    $perimeter++;
                } elseif (!isset($seen[$ny][$nx])) {
                    $seen[$ny][$nx] = true;
                    $queue[]        = [$ny, $nx];
                }

                [$ey, $ex] = self::DIRECTIONS[($i + 1) % 4];

                $side     = self::plantAt($grid, $ny, $nx) === $plant;
                $adjacent = self::plantAt($grid, $y + $ey, $x + $ex) === $plant;
                $diagonal = self::plantAt($grid, $ny + $ey, $nx + $ex) === $plant;

                if (!$side && !$adjacent || $side && $adjacent && !$diagonal) {
                    $corners++;
                }
            }
        }

        return [$area, $perimeter, $corners];
    }

    private static function plantAt(array $grid, int $y, int $x): ?string
    {
        return $grid[$y][$x] ?? null;
    }
}
