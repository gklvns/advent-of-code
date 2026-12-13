<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2023;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class GearRatios extends Task
{
    public static function day(): int
    {
        return 3;
    }

    protected static function parse(string $file): array
    {
        return array_map(trim(...), File::lines($file));
    }

    protected static function partOne(array $grid): int
    {
        return self::scan($grid)[0];
    }

    protected static function partTwo(array $grid): int
    {
        return array_sum(
            array_map(
                static fn (array $numbers): int => count($numbers) === 2 ? $numbers[0] * $numbers[1] : 0,
                self::scan($grid)[1],
            ),
        );
    }

    private static function scan(array $grid): array
    {
        $sum   = 0;
        $gears = [];

        foreach ($grid as $y => $row) {
            preg_match_all('/\d+/', $row, $matches, PREG_OFFSET_CAPTURE);

            foreach ($matches[0] as [$number, $start]) {
                $isPart = false;

                for ($ny = $y - 1; $ny <= $y + 1; $ny++) {
                    for ($nx = $start - 1; $nx <= $start + strlen($number); $nx++) {
                        $char = $nx < 0 ? null : ($grid[$ny][$nx] ?? null);

                        if ($char === null || $char === '.' || ctype_digit($char)) {
                            continue;
                        }

                        $isPart = true;

                        if ($char === '*') {
                            $gears["$ny,$nx"][] = (int) $number;
                        }
                    }
                }

                $sum += $isPart ? (int) $number : 0;
            }
        }

        return [$sum, $gears];
    }
}
