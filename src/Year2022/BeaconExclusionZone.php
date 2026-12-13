<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2022;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class BeaconExclusionZone extends Task
{
    private const int EXAMPLE_SENSORS = 14;
    private const int EXAMPLE_ROW     = 10;
    private const int EXAMPLE_LIMIT   = 20;
    private const int INPUT_ROW       = 2000000;
    private const int INPUT_LIMIT     = 4000000;
    private const int FREQUENCY       = 4000000;

    public static function day(): int
    {
        return 15;
    }

    protected static function parse(string $file): array
    {
        return array_map(
            static function (string $line): array {
                preg_match_all('/-?\d+/', $line, $matches);

                [$sx, $sy, $bx, $by] = array_map(intval(...), $matches[0]);

                return [$sx, $sy, abs($sx - $bx) + abs($sy - $by), $bx, $by];
            },
            File::lines($file),
        );
    }

    protected static function partOne(array $sensors): int
    {
        return self::countExcluded($sensors, count($sensors) === self::EXAMPLE_SENSORS ? self::EXAMPLE_ROW : self::INPUT_ROW);
    }

    protected static function partTwo(array $sensors): ?int
    {
        $position = self::findBeacon($sensors, count($sensors) === self::EXAMPLE_SENSORS ? self::EXAMPLE_LIMIT : self::INPUT_LIMIT);

        return $position === null ? null : $position[0] * self::FREQUENCY + $position[1];
    }

    private static function countExcluded(array $sensors, int $row): int
    {
        $intervals = [];
        $beacons   = [];

        foreach ($sensors as [$sx, $sy, $radius, $bx, $by]) {
            $reach = $radius - abs($sy - $row);

            if ($reach >= 0) {
                $intervals[] = [$sx - $reach, $sx + $reach];
            }

            if ($by === $row) {
                $beacons[$bx] = true;
            }
        }

        sort($intervals);

        $covered = 0;
        $end     = PHP_INT_MIN;

        foreach ($intervals as [$from, $to]) {
            if ($to <= $end) {
                continue;
            }

            $covered += $to - max($from, $end + 1) + 1;
            $end     = $to;
        }

        foreach (array_keys($beacons) as $x) {
            foreach ($intervals as [$from, $to]) {
                if ($x >= $from && $x <= $to) {
                    $covered--;

                    break;
                }
            }
        }

        return $covered;
    }

    private static function findBeacon(array $sensors, int $limit): ?array
    {
        $ascending  = [];
        $descending = [];

        foreach ($sensors as [$sx, $sy, $radius]) {
            $ascending[]  = $sy - $sx + $radius + 1;
            $ascending[]  = $sy - $sx - $radius - 1;
            $descending[] = $sy + $sx + $radius + 1;
            $descending[] = $sy + $sx - $radius - 1;
        }

        foreach (array_unique($ascending) as $a) {
            foreach (array_unique($descending) as $b) {
                if (($b - $a) % 2 !== 0) {
                    continue;
                }

                $x = intdiv($b - $a, 2);
                $y = intdiv($a + $b, 2);

                if ($x < 0 || $y < 0 || $x > $limit || $y > $limit) {
                    continue;
                }

                if (array_all($sensors, static fn (array $s): bool => abs($s[0] - $x) + abs($s[1] - $y) > $s[2])) {
                    return [$x, $y];
                }
            }
        }

        return null;
    }
}
