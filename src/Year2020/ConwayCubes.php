<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2020;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class ConwayCubes extends Task
{
    private const int CYCLES = 6;

    public static function day(): int
    {
        return 17;
    }

    protected static function parse(string $file): array
    {
        $active = [];

        foreach (File::lines($file) as $y => $line) {
            foreach (str_split(trim($line)) as $x => $char) {
                if ($char === '#') {
                    $active[] = [$x, $y];
                }
            }
        }

        return $active;
    }

    protected static function partOne(array $active): int
    {
        return self::simulate($active, 3);
    }

    protected static function partTwo(array $active): int
    {
        return self::simulate($active, 4);
    }

    private static function simulate(array $slice, int $dimensions): int
    {
        $offsets = self::offsets($dimensions);
        $padding = array_fill(0, $dimensions - 2, 0);
        $active  = [];

        foreach ($slice as $cube) {
            $active[implode(',', [...$cube, ...$padding])] = [...$cube, ...$padding];
        }

        for ($cycle = 0; $cycle < self::CYCLES; $cycle++) {
            $counts = [];

            foreach ($active as $cube) {
                foreach ($offsets as $offset) {
                    $neighbour = implode(',', array_map(static fn (int $a, int $b): int => $a + $b, $cube, $offset));

                    $counts[$neighbour] = ($counts[$neighbour] ?? 0) + 1;
                }
            }

            $next = [];

            foreach ($counts as $key => $count) {
                if ($count === 3 || $count === 2 && isset($active[$key])) {
                    $next[$key] = array_map(intval(...), explode(',', $key));
                }
            }

            $active = $next;
        }

        return count($active);
    }

    private static function offsets(int $dimensions): array
    {
        $offsets = [[]];

        for ($dimension = 0; $dimension < $dimensions; $dimension++) {
            $extended = [];

            foreach ($offsets as $offset) {
                foreach ([-1, 0, 1] as $step) {
                    $extended[] = [...$offset, $step];
                }
            }

            $offsets = $extended;
        }

        return array_values(
            array_filter(
                $offsets,
                static fn (array $offset): bool => array_any($offset, static fn (int $step): bool => $step !== 0),
            ),
        );
    }
}
