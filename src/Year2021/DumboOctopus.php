<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2021;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class DumboOctopus extends Task
{
    private const int STEPS     = 100;
    private const int THRESHOLD = 9;

    public static function day(): int
    {
        return 11;
    }

    protected static function parse(string $file): array
    {
        return array_map(
            static fn (string $line): array => array_map(intval(...), str_split(trim($line))),
            File::lines($file),
        );
    }

    protected static function partOne(array $grid): int
    {
        $total = 0;

        for ($step = 1; $step <= self::STEPS; $step++) {
            $total += self::step($grid);
        }

        return $total;
    }

    protected static function partTwo(array $grid): int
    {
        $cells = count($grid) * count($grid[0]);

        $step = 1;

        while (self::step($grid) !== $cells) {
            $step++;
        }

        return $step;
    }

    private static function step(array &$grid): int
    {
        $queue  = [];
        $queued = [];

        foreach ($grid as $y => $row) {
            foreach (array_keys($row) as $x) {
                if (++$grid[$y][$x] > self::THRESHOLD) {
                    $queue[]         = [$y, $x];
                    $queued["$y,$x"] = true;
                }
            }
        }

        for ($i = 0; $i < count($queue); $i++) {
            [$y, $x] = $queue[$i];

            for ($dy = -1; $dy <= 1; $dy++) {
                for ($dx = -1; $dx <= 1; $dx++) {
                    $ny = $y + $dy;
                    $nx = $x + $dx;

                    if (isset($grid[$ny][$nx]) && !isset($queued["$ny,$nx"]) && ++$grid[$ny][$nx] > self::THRESHOLD) {
                        $queue[]           = [$ny, $nx];
                        $queued["$ny,$nx"] = true;
                    }
                }
            }
        }

        foreach ($queue as [$y, $x]) {
            $grid[$y][$x] = 0;
        }

        return count($queue);
    }
}
