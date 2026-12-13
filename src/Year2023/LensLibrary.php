<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2023;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class LensLibrary extends Task
{
    private const int BOXES = 256;

    public static function day(): int
    {
        return 15;
    }

    protected static function parse(string $file): array
    {
        return explode(',', preg_replace('/\s+/', '', File::contents($file)));
    }

    protected static function partOne(array $steps): int
    {
        return array_sum(array_map(self::hash(...), $steps));
    }

    protected static function partTwo(array $steps): int
    {
        $boxes = array_fill(0, self::BOXES, []);

        foreach ($steps as $step) {
            preg_match('/^(\w+)([=-])(\d*)$/', $step, $matches);

            [, $label, $operation, $focalLength] = $matches;

            $box = self::hash($label);

            if ($operation === '-') {
                unset($boxes[$box][$label]);
            } else {
                $boxes[$box][$label] = (int) $focalLength;
            }
        }

        $power = 0;

        foreach ($boxes as $box => $lenses) {
            foreach (array_values($lenses) as $slot => $focalLength) {
                $power += ($box + 1) * ($slot + 1) * $focalLength;
            }
        }

        return $power;
    }

    private static function hash(string $text): int
    {
        $hash = 0;

        foreach (str_split($text) as $char) {
            $hash = ($hash + ord($char)) * 17 % self::BOXES;
        }

        return $hash;
    }
}
