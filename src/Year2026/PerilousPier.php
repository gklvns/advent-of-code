<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2026;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class PerilousPier extends Task
{
    private const string UNKNOWN = '?';

    private static array $barcodes = [];

    public static function run(string $file): void
    {
        self::$barcodes = File::lines($file);

        self::countInstructions();
        self::countInstructionsForSingleBarcode();
    }

    public static function day(): int
    {
        return 4;
    }

    private static function countInstructions(): void
    {
        self::result(array_sum(array_map(self::shortestInstructions(...), self::$barcodes)));
    }

    private static function countInstructionsForSingleBarcode(): void
    {
        self::result(self::shortestInstructions(implode('', self::$barcodes)));
    }

    private static function shortestInstructions(string $barcode): int
    {
        $length = strlen($barcode);
        $cells  = str_split($barcode);

        for ($period = 1; $period < $length; $period++) {
            $colors = [];

            foreach ($cells as $position => $color) {
                if ($color === self::UNKNOWN) {
                    continue;
                }

                if (($colors[$position % $period] ??= $color) !== $color) {
                    continue 2;
                }
            }

            return $period;
        }

        return max($length, 1);
    }
}
