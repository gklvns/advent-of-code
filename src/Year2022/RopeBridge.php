<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2022;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class RopeBridge extends Task
{
    private const array STEPS = ['U' => [-1, 0], 'R' => [0, 1], 'D' => [1, 0], 'L' => [0, -1]];

    private const int SHORT_ROPE = 2;
    private const int LONG_ROPE  = 10;

    public static function day(): int
    {
        return 9;
    }

    protected static function parse(string $file): array
    {
        return array_map(
            static fn (string $line): array => [self::STEPS[$line[0]], (int) substr($line, 2)],
            File::lines($file),
        );
    }

    protected static function partOne(array $moves): int
    {
        return self::countTailPositions($moves, self::SHORT_ROPE);
    }

    protected static function partTwo(array $moves): int
    {
        return self::countTailPositions($moves, self::LONG_ROPE);
    }

    private static function countTailPositions(array $moves, int $length): int
    {
        $knots   = array_fill(0, $length, [0, 0]);
        $visited = ['0,0' => true];

        foreach ($moves as [[$dy, $dx], $count]) {
            for ($step = 0; $step < $count; $step++) {
                $knots[0][0] += $dy;
                $knots[0][1] += $dx;

                for ($i = 1; $i < $length; $i++) {
                    $gapY = $knots[$i - 1][0] - $knots[$i][0];
                    $gapX = $knots[$i - 1][1] - $knots[$i][1];

                    if (abs($gapY) > 1 || abs($gapX) > 1) {
                        $knots[$i][0] += $gapY <=> 0;
                        $knots[$i][1] += $gapX <=> 0;
                    }
                }

                $visited[$knots[$length - 1][0] . ',' . $knots[$length - 1][1]] = true;
            }
        }

        return count($visited);
    }
}
