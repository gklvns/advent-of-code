<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2020;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class ReportRepair extends Task
{
    private const int TARGET = 2020;

    public static function day(): int
    {
        return 1;
    }

    /**
     * @return int[]
     */
    protected static function parse(string $file): array
    {
        return array_map(intval(...), File::lines($file));
    }

    /**
     * @param int[] $entries
     */
    protected static function partOne(array $entries): int
    {
        $lookup = array_flip($entries);

        foreach ($entries as $a) {
            if (isset($lookup[self::TARGET - $a])) {
                return $a * (self::TARGET - $a);
            }
        }

        return 0;
    }

    /**
     * @param int[] $entries
     */
    protected static function partTwo(array $entries): int
    {
        $lookup = array_flip($entries);

        foreach ($entries as $i => $a) {
            foreach (array_slice($entries, $i + 1) as $b) {
                if (isset($lookup[self::TARGET - $a - $b])) {
                    return $a * $b * (self::TARGET - $a - $b);
                }
            }
        }

        return 0;
    }
}
