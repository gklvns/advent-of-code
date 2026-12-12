<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2025;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class Playground extends Task
{
    private static int $iterations = 1000;

    private static int $threeLargestCircuits = 0;

    private static int $lastJunctionBoxes = 0;

    public static function run(string $file): void
    {
        self::$iterations = str_ends_with($file, 'example.txt') ? 10 : 1000;

        $boxes = array_map(
            static fn (string $line) => array_map(intval(...), explode(',', $line)),
            File::lines($file),
        );

        self::connectCircuits($boxes);

        self::result(self::$threeLargestCircuits);
        self::result(self::$lastJunctionBoxes);
    }

    public static function day(): int
    {
        return 8;
    }

    private static function connectCircuits(array $boxes): void
    {
        $count      = count($boxes);
        $parent     = range(0, $count - 1);
        $size       = array_fill(0, $count, 1);
        $components = $count;

        [$from, $to] = self::sortedConnections($boxes);

        $threeLargest = null;
        $lastBoxes    = null;

        foreach ($from as $i => $a) {
            $b = $to[$i];

            $rootA = self::root($parent, $a);
            $rootB = self::root($parent, $b);

            if ($rootA !== $rootB) {
                $parent[$rootB] = $rootA;
                $size[$rootA]   += $size[$rootB];
                $components--;
            }

            if ($i === self::$iterations - 1) {
                $sizes = array_map(
                    static fn (int $box) => $size[$box],
                    array_filter(array_keys($parent), static fn (int $box) => $parent[$box] === $box),
                );

                sort($sizes);

                $threeLargest = array_product(array_slice($sizes, -3));
            }

            if ($components === 1 && $lastBoxes === null) {
                $lastBoxes = $boxes[$a][0] * $boxes[$b][0];
            }

            if ($threeLargest !== null && $lastBoxes !== null) {
                break;
            }
        }

        self::$threeLargestCircuits = $threeLargest ?? 0;
        self::$lastJunctionBoxes    = $lastBoxes ?? 0;
    }

    /**
     * @return array{int[], int[]}
     */
    private static function sortedConnections(array $boxes): array
    {
        $count = count($boxes);

        $distances = $from = $to = [];

        for ($i = 0; $i < $count; $i++) {
            [$xi, $yi, $zi] = $boxes[$i];

            for ($j = $i + 1; $j < $count; $j++) {
                [$xj, $yj, $zj] = $boxes[$j];

                $distances[] = ($xi - $xj) ** 2 + ($yi - $yj) ** 2 + ($zi - $zj) ** 2;
                $from[]      = $i;
                $to[]        = $j;
            }
        }

        array_multisort($distances, $from, $to);

        return [$from, $to];
    }

    private static function root(array &$parent, int $box): int
    {
        while ($parent[$box] !== $box) {
            $parent[$box] = $parent[$parent[$box]];
            $box          = $parent[$box];
        }

        return $box;
    }
}
