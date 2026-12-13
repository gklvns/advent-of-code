<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2024;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class ResonantCollinearity extends Task
{
    public static function day(): int
    {
        return 8;
    }

    protected static function parse(string $file): array
    {
        $grid     = array_map(trim(...), File::lines($file));
        $antennas = [];

        foreach ($grid as $y => $row) {
            foreach (str_split($row) as $x => $char) {
                if ($char !== '.') {
                    $antennas[$char][] = [$y, $x];
                }
            }
        }

        return [$antennas, count($grid), strlen($grid[0])];
    }

    protected static function partOne(array $map): int
    {
        return self::countAntinodes($map, false);
    }

    protected static function partTwo(array $map): int
    {
        return self::countAntinodes($map, true);
    }

    private static function countAntinodes(array $map, bool $harmonics): int
    {
        [$antennas, $height, $width] = $map;

        $antinodes = [];

        foreach ($antennas as $positions) {
            foreach ($positions as $i => [$ay, $ax]) {
                foreach ($positions as $j => [$by, $bx]) {
                    if ($i === $j) {
                        continue;
                    }

                    $dy = $by - $ay;
                    $dx = $bx - $ax;
                    $y  = $harmonics ? $by : $by + $dy;
                    $x  = $harmonics ? $bx : $bx + $dx;

                    while ($y >= 0 && $x >= 0 && $y < $height && $x < $width) {
                        $antinodes[$y * $width + $x] = true;

                        if (!$harmonics) {
                            break;
                        }

                        $y += $dy;
                        $x += $dx;
                    }
                }
            }
        }

        return count($antinodes);
    }
}
