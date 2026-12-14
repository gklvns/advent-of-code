<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2020;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class RainRisk extends Task
{
    private const array COMPASS = ['N' => [0, 1], 'E' => [1, 0], 'S' => [0, -1], 'W' => [-1, 0]];

    public static function day(): int
    {
        return 12;
    }

    protected static function parse(string $file): array
    {
        return array_map(
            static fn (string $line): array => [$line[0], (int) substr(trim($line), 1)],
            File::lines($file),
        );
    }

    protected static function partOne(array $instructions): int
    {
        $x       = 0;
        $y       = 0;
        $heading = [1, 0];

        foreach ($instructions as [$action, $value]) {
            if (isset(self::COMPASS[$action])) {
                $x += self::COMPASS[$action][0] * $value;
                $y += self::COMPASS[$action][1] * $value;
            } elseif ($action === 'F') {
                $x += $heading[0] * $value;
                $y += $heading[1] * $value;
            } else {
                $heading = self::rotate($heading, $action === 'R' ? $value : -$value);
            }
        }

        return abs($x) + abs($y);
    }

    protected static function partTwo(array $instructions): int
    {
        $x        = 0;
        $y        = 0;
        $waypoint = [10, 1];

        foreach ($instructions as [$action, $value]) {
            if (isset(self::COMPASS[$action])) {
                $waypoint[0] += self::COMPASS[$action][0] * $value;
                $waypoint[1] += self::COMPASS[$action][1] * $value;
            } elseif ($action === 'F') {
                $x += $waypoint[0] * $value;
                $y += $waypoint[1] * $value;
            } else {
                $waypoint = self::rotate($waypoint, $action === 'R' ? $value : -$value);
            }
        }

        return abs($x) + abs($y);
    }

    private static function rotate(array $vector, int $degrees): array
    {
        for ($turns = (($degrees % 360) + 360) % 360 / 90; $turns > 0; $turns--) {
            $vector = [$vector[1], -$vector[0]];
        }

        return $vector;
    }
}
