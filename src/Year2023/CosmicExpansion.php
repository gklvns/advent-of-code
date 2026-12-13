<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2023;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class CosmicExpansion extends Task
{
    private const int SHORT_EXPANSION = 2;
    private const int LONG_EXPANSION  = 1000000;

    private static array $rows    = [];
    private static array $columns = [];

    public static function run(string $file): void
    {
        self::$rows    = [];
        self::$columns = [];

        foreach (File::lines($file) as $y => $line) {
            foreach (str_split(trim($line)) as $x => $char) {
                if ($char === '#') {
                    self::$rows[]    = $y;
                    self::$columns[] = $x;
                }
            }
        }

        self::sumDistances(self::SHORT_EXPANSION);
        self::sumDistances(self::LONG_EXPANSION);
    }

    public static function day(): int
    {
        return 11;
    }

    private static function sumDistances(int $expansion): void
    {
        self::result(self::sumAxis(self::$rows, $expansion) + self::sumAxis(self::$columns, $expansion));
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
