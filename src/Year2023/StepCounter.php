<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2023;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class StepCounter extends Task
{
    private const array DIRECTIONS = [[-1, 0], [0, 1], [1, 0], [0, -1]];

    private const int EXAMPLE_STEPS = 6;
    private const int SHORT_STEPS   = 64;
    private const int LONG_STEPS    = 26501365;
    private const int INPUT_SIZE    = 131;

    private static array $grid = [];

    public static function run(string $file): void
    {
        self::$grid = array_map(trim(...), File::lines($file));

        $size  = count(self::$grid);
        $start = [0, 0];

        foreach (self::$grid as $y => $row) {
            if (($x = strpos($row, 'S')) !== false) {
                $start = [$y, $x];
            }
        }

        self::result(
            self::countReachable(
                self::distances($start, false, $size),
                $size === self::INPUT_SIZE ? self::SHORT_STEPS : self::EXAMPLE_STEPS,
            ),
        );

        if ($size !== self::INPUT_SIZE) {
            return;
        }

        $half      = intdiv($size, 2);
        $distances = self::distances($start, true, $half + 2 * $size);
        $samples   = array_map(
            static fn (int $n): int => self::countReachable($distances, $half + $n * $size),
            [0, 1, 2],
        );

        $n = intdiv(self::LONG_STEPS - $half, $size);
        $a = intdiv($samples[2] - 2 * $samples[1] + $samples[0], 2);
        $b = $samples[1] - $samples[0] - $a;

        self::result($a * $n * $n + $b * $n + $samples[0]);
    }

    public static function day(): int
    {
        return 21;
    }

    private static function distances(array $start, bool $infinite, int $limit): array
    {
        $size      = count(self::$grid);
        $distances = [$start[0] . ',' . $start[1] => 0];
        $queue     = [$start];
        $steps     = [0];

        for ($i = 0; $i < count($queue); $i++) {
            [$y, $x] = $queue[$i];

            if ($steps[$i] >= $limit) {
                continue;
            }

            foreach (self::DIRECTIONS as [$dy, $dx]) {
                $ny = $y + $dy;
                $nx = $x + $dx;

                if (!$infinite && ($ny < 0 || $nx < 0 || $ny >= $size || $nx >= $size)) {
                    continue;
                }

                if (self::$grid[(($ny % $size) + $size) % $size][(($nx % $size) + $size) % $size] === '#' || isset($distances["$ny,$nx"])) {
                    continue;
                }

                $distances["$ny,$nx"] = $steps[$i] + 1;
                $queue[]              = [$ny, $nx];
                $steps[]              = $steps[$i] + 1;
            }
        }

        return $distances;
    }

    private static function countReachable(array $distances, int $steps): int
    {
        return count(
            array_filter(
                $distances,
                static fn (int $distance): bool => $distance <= $steps && $distance % 2 === $steps % 2,
            ),
        );
    }
}
