<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2024;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class GardenGroups extends Task
{
    private const array DIRECTIONS = [[-1, 0], [0, 1], [1, 0], [0, -1]];

    private static array $grid = [];

    public static function run(string $file): void
    {
        self::$grid = array_map(static fn (string $line): array => str_split(trim($line)), File::lines($file));

        $seen  = [];
        $fence = 0;
        $bulk  = 0;

        foreach (self::$grid as $y => $row) {
            foreach (array_keys($row) as $x) {
                if (isset($seen[$y][$x])) {
                    continue;
                }

                [$area, $perimeter, $sides] = self::measure($y, $x, $seen);

                $fence += $area * $perimeter;
                $bulk  += $area * $sides;
            }
        }

        self::result($fence);
        self::result($bulk);
    }

    public static function day(): int
    {
        return 12;
    }

    private static function measure(int $startY, int $startX, array &$seen): array
    {
        $plant     = self::$grid[$startY][$startX];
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

                if (self::plantAt($ny, $nx) !== $plant) {
                    $perimeter++;
                } elseif (!isset($seen[$ny][$nx])) {
                    $seen[$ny][$nx] = true;
                    $queue[]        = [$ny, $nx];
                }

                [$ey, $ex] = self::DIRECTIONS[($i + 1) % 4];

                $side     = self::plantAt($ny, $nx) === $plant;
                $adjacent = self::plantAt($y + $ey, $x + $ex) === $plant;
                $diagonal = self::plantAt($ny + $ey, $nx + $ex) === $plant;

                if (!$side && !$adjacent || $side && $adjacent && !$diagonal) {
                    $corners++;
                }
            }
        }

        return [$area, $perimeter, $corners];
    }

    private static function plantAt(int $y, int $x): ?string
    {
        return self::$grid[$y][$x] ?? null;
    }
}
