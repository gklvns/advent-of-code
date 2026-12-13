<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2024;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class ResonantCollinearity extends Task
{
    private static array $antennas = [];
    private static int   $height   = 0;
    private static int   $width    = 0;

    public static function run(string $file): void
    {
        $grid = array_map(trim(...), File::lines($file));

        self::$antennas = [];
        self::$height   = count($grid);
        self::$width    = strlen($grid[0]);

        foreach ($grid as $y => $row) {
            foreach (str_split($row) as $x => $char) {
                if ($char !== '.') {
                    self::$antennas[$char][] = [$y, $x];
                }
            }
        }

        self::countAntinodes(false);
        self::countAntinodes(true);
    }

    public static function day(): int
    {
        return 8;
    }

    private static function countAntinodes(bool $harmonics): void
    {
        $antinodes = [];

        foreach (self::$antennas as $positions) {
            foreach ($positions as $i => [$ay, $ax]) {
                foreach ($positions as $j => [$by, $bx]) {
                    if ($i === $j) {
                        continue;
                    }

                    $dy = $by - $ay;
                    $dx = $bx - $ax;
                    $y  = $harmonics ? $by : $by + $dy;
                    $x  = $harmonics ? $bx : $bx + $dx;

                    while ($y >= 0 && $x >= 0 && $y < self::$height && $x < self::$width) {
                        $antinodes[$y * self::$width + $x] = true;

                        if (!$harmonics) {
                            break;
                        }

                        $y += $dy;
                        $x += $dx;
                    }
                }
            }
        }

        self::result(count($antinodes));
    }
}
