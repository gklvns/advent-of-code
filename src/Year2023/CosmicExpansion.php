<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2023;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class CosmicExpansion extends Task
{
    private const int SHORT_EXPANSION = 2;
    private const int LONG_EXPANSION  = 1000000;

    public static function day(): int
    {
        return 11;
    }

    protected static function parse(string $file): array
    {
        $rows    = [];
        $columns = [];

        foreach (File::lines($file) as $y => $line) {
            foreach (str_split(trim($line)) as $x => $char) {
                if ($char === '#') {
                    $rows[]    = $y;
                    $columns[] = $x;
                }
            }
        }

        return [$rows, $columns];
    }

    protected static function partOne(array $galaxies): int
    {
        return self::sumDistances($galaxies, self::SHORT_EXPANSION);
    }

    protected static function partTwo(array $galaxies): int
    {
        return self::sumDistances($galaxies, self::LONG_EXPANSION);
    }

    private static function sumDistances(array $galaxies, int $expansion): int
    {
        [$rows, $columns] = $galaxies;

        return self::sumAxis($rows, $expansion) + self::sumAxis($columns, $expansion);
    }

    private static function sumAxis(array $positions, int $expansion): int
    {
        sort($positions);

        $occupied = array_flip($positions);
        $expanded = [];
        $offset   = 0;

        for ($position = 0, $last = end($positions); $position <= $last; $position++) {
            if (!isset($occupied[$position])) {
                $offset += $expansion - 1;
            }

            $expanded[$position] = $position + $offset;
        }

        $sum    = 0;
        $prefix = 0;

        foreach ($positions as $index => $position) {
            $coordinate = $expanded[$position];

            $sum    += $coordinate * $index - $prefix;
            $prefix += $coordinate;
        }

        return $sum;
    }
}
