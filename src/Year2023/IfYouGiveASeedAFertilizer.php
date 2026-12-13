<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2023;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class IfYouGiveASeedAFertilizer extends Task
{
    public static function day(): int
    {
        return 5;
    }

    protected static function parse(string $file): array
    {
        $sections = preg_split('/\R\R/', trim(File::contents($file)));
        $seeds    = array_map(intval(...), preg_split('/\s+/', trim(substr(array_shift($sections), 6))));

        $maps = array_map(
            static fn (string $section): array => array_map(
                static fn (string $line): array => array_map(intval(...), explode(' ', trim($line))),
                array_slice(preg_split('/\R/', trim($section)), 1),
            ),
            $sections,
        );

        return [$seeds, $maps];
    }

    protected static function partOne(array $almanac): int
    {
        [$seeds, $maps] = $almanac;

        return self::lowestLocation(array_map(static fn (int $seed): array => [$seed, $seed], $seeds), $maps);
    }

    protected static function partTwo(array $almanac): int
    {
        [$seeds, $maps] = $almanac;

        return self::lowestLocation(
            array_map(
                static fn (array $pair): array => [$pair[0], $pair[0] + $pair[1] - 1],
                array_chunk($seeds, 2),
            ),
            $maps,
        );
    }

    private static function lowestLocation(array $ranges, array $maps): int
    {
        foreach ($maps as $map) {
            $mapped = [];

            while ($ranges !== []) {
                [$start, $end] = array_pop($ranges);

                foreach ($map as [$destination, $source, $length]) {
                    $overlapStart = max($start, $source);
                    $overlapEnd   = min($end, $source + $length - 1);

                    if ($overlapStart > $overlapEnd) {
                        continue;
                    }

                    $mapped[] = [$overlapStart - $source + $destination, $overlapEnd - $source + $destination];

                    if ($start < $overlapStart) {
                        $ranges[] = [$start, $overlapStart - 1];
                    }

                    if ($end > $overlapEnd) {
                        $ranges[] = [$overlapEnd + 1, $end];
                    }

                    continue 2;
                }

                $mapped[] = [$start, $end];
            }

            $ranges = $mapped;
        }

        return min(array_column($ranges, 0));
    }
}
