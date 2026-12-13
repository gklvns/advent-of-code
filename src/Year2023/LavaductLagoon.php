<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2023;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class LavaductLagoon extends Task
{
    private const array STEPS = ['U' => [-1, 0], 'R' => [0, 1], 'D' => [1, 0], 'L' => [0, -1]];

    private const array HEX_DIRECTIONS = ['R', 'D', 'L', 'U'];

    public static function day(): int
    {
        return 18;
    }

    protected static function parse(string $file): array
    {
        $plan   = [];
        $hidden = [];

        foreach (File::lines($file) as $line) {
            preg_match('/^(\w) (\d+) \(#(\w{5})(\d)\)$/', trim($line), $matches);

            $plan[]   = [$matches[1], (int) $matches[2]];
            $hidden[] = [self::HEX_DIRECTIONS[(int) $matches[4]], hexdec($matches[3])];
        }

        return [$plan, $hidden];
    }

    protected static function partOne(array $instructions): int
    {
        return self::measure($instructions[0]);
    }

    protected static function partTwo(array $instructions): int
    {
        return self::measure($instructions[1]);
    }

    private static function measure(array $instructions): int
    {
        $y        = 0;
        $x        = 0;
        $area     = 0;
        $boundary = 0;

        foreach ($instructions as [$direction, $distance]) {
            [$dy, $dx] = self::STEPS[$direction];

            $nextY = $y + $dy * $distance;
            $nextX = $x + $dx * $distance;

            $area     += $x * $nextY - $nextX * $y;
            $boundary += $distance;

            $y = $nextY;
            $x = $nextX;
        }

        return intdiv(abs($area) + $boundary, 2) + 1;
    }
}
