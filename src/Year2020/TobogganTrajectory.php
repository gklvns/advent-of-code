<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2020;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class TobogganTrajectory extends Task
{
    private const array SLOPES = [[1, 1], [3, 1], [5, 1], [7, 1], [1, 2]];

    private const array SLOPE = [3, 1];

    public static function day(): int
    {
        return 3;
    }

    protected static function parse(string $file): array
    {
        return array_map(trim(...), File::lines($file));
    }

    protected static function partOne(array $forest): int
    {
        return self::countTrees($forest, self::SLOPE[0], self::SLOPE[1]);
    }

    protected static function partTwo(array $forest): int
    {
        return array_product(
            array_map(
                static fn (array $slope): int => self::countTrees($forest, $slope[0], $slope[1]),
                self::SLOPES,
            ),
        );
    }

    private static function countTrees(array $forest, int $right, int $down): int
    {
        $width = strlen($forest[0]);
        $trees = 0;

        for ($y = $down, $x = $right; $y < count($forest); $y += $down, $x += $right) {
            $trees += $forest[$y][$x % $width] === '#' ? 1 : 0;
        }

        return $trees;
    }
}
