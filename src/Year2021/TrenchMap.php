<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2021;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class TrenchMap extends Task
{
    private const int SHORT_STEPS = 2;
    private const int LONG_STEPS  = 50;

    public static function day(): int
    {
        return 20;
    }

    protected static function parse(string $file): array
    {
        [$algorithm, $image] = preg_split('/\R\R/', trim(File::contents($file)));

        return [
            str_replace(["\r", "\n"], '', $algorithm),
            array_map(
                static fn (string $row): array => array_map(static fn (string $char): int => (int) ($char === '#'), str_split(trim($row))),
                preg_split('/\R/', $image),
            ),
        ];
    }

    protected static function partOne(array $input): int
    {
        return self::countLit($input, self::SHORT_STEPS);
    }

    protected static function partTwo(array $input): int
    {
        return self::countLit($input, self::LONG_STEPS);
    }

    private static function countLit(array $input, int $steps): int
    {
        [$algorithm, $pixels] = $input;

        $background = 0;

        for ($step = 1; $step <= $steps; $step++) {
            $pixels     = self::enhance($pixels, $background, $algorithm);
            $background = (int) ($algorithm[$background === 1 ? 511 : 0] === '#');
        }

        return array_sum(array_map(array_sum(...), $pixels));
    }

    private static function enhance(array $pixels, int $background, string $algorithm): array
    {
        $height = count($pixels);
        $width  = count($pixels[0]);
        $next   = [];

        for ($y = -1; $y <= $height; $y++) {
            $row = [];

            for ($x = -1; $x <= $width; $x++) {
                $index = 0;

                for ($dy = -1; $dy <= 1; $dy++) {
                    for ($dx = -1; $dx <= 1; $dx++) {
                        $index = $index * 2 + ($pixels[$y + $dy][$x + $dx] ?? $background);
                    }
                }

                $row[] = (int) ($algorithm[$index] === '#');
            }

            $next[] = $row;
        }

        return $next;
    }
}
