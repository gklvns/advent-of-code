<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2021;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class SonarSweep extends Task
{
    private const int WINDOW = 3;

    public static function day(): int
    {
        return 1;
    }

    protected static function parse(string $file): array
    {
        return array_map(intval(...), File::lines($file));
    }

    protected static function partOne(array $depths): int
    {
        return self::countIncreases($depths, 1);
    }

    protected static function partTwo(array $depths): int
    {
        return self::countIncreases($depths, self::WINDOW);
    }

    private static function countIncreases(array $depths, int $gap): int
    {
        $count = 0;

        for ($i = $gap, $total = count($depths); $i < $total; $i++) {
            $count += $depths[$i] > $depths[$i - $gap] ? 1 : 0;
        }

        return $count;
    }
}
