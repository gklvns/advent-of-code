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

    public static function day(): int
    {
        return 21;
    }

    protected static function parse(string $file): array
    {
        return array_map(trim(...), File::lines($file));
    }

    protected static function partOne(array $grid): int
    {
        $size = count($grid);

        return self::countReachable(
            self::distances($grid, self::start($grid), false, $size),
            $size === self::INPUT_SIZE ? self::SHORT_STEPS : self::EXAMPLE_STEPS,
        );
    }

    protected static function partTwo(array $grid): ?int
    {
        $size = count($grid);

        if ($size !== self::INPUT_SIZE) {
            return null;
        }

        $half      = intdiv($size, 2);
        $distances = self::distances($grid, self::start($grid), true, $half + 2 * $size);
        $samples   = array_map(
            static fn (int $n): int => self::countReachable($distances, $half + $n * $size),
            [0, 1, 2],
        );

        $n = intdiv(self::LONG_STEPS - $half, $size);
        $a = intdiv($samples[2] - 2 * $samples[1] + $samples[0], 2);
        $b = $samples[1] - $samples[0] - $a;

        return $a * $n * $n + $b * $n + $samples[0];
    }

    private static function start(array $grid): array
    {
        $start = [0, 0];

        foreach ($grid as $y => $row) {
            if (($x = strpos($row, 'S')) !== false) {
                $start = [$y, $x];
            }
        }

        return $start;
    }

    private static function distances(array $grid, array $start, bool $infinite, int $limit): array
    {
        $size      = count($grid);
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

                if ($grid[(($ny % $size) + $size) % $size][(($nx % $size) + $size) % $size] === '#' || isset($distances["$ny,$nx"])) {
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
