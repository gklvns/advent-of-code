<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2021;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class TrenchMap extends Task
{
    private const int SHORT_STEPS = 2;
    private const int LONG_STEPS  = 50;

    public static function run(string $file): void
    {
        [$algorithm, $image] = preg_split('/\R\R/', trim(File::contents($file)));

        $algorithm = str_replace(["\r", "\n"], '', $algorithm);
        $pixels    = array_map(
            static fn (string $row): array => array_map(static fn (string $char): int => (int) ($char === '#'),
                str_split(trim($row))),
            preg_split('/\R/', $image),
        );

        $background = 0;
        $lit        = [];

        for ($step = 1; $step <= self::LONG_STEPS; $step++) {
            $pixels = self::enhance($pixels, $background, $algorithm);
            $background = (int) ($algorithm[$background === 1 ? 511 : 0] === '#');

            if ($step === self::SHORT_STEPS || $step === self::LONG_STEPS) {
                $lit[] = array_sum(array_map(array_sum(...), $pixels));
            }
        }

        self::result($lit[0]);
        self::result($lit[1]);
    }

    public static function day(): int
    {
        return 20;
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
