<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2024;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class MullItOver extends Task
{
    private const string INSTRUCTION = '/mul\((\d{1,3}),(\d{1,3})\)|do\(\)|don\'t\(\)/';

    public static function day(): int
    {
        return 3;
    }

    protected static function parse(string $file): array
    {
        preg_match_all(self::INSTRUCTION, File::contents($file), $matches, PREG_SET_ORDER);

        return $matches;
    }

    protected static function partOne(array $instructions): int
    {
        return self::sumProducts($instructions, false);
    }

    protected static function partTwo(array $instructions): int
    {
        return self::sumProducts($instructions, true);
    }

    private static function sumProducts(array $instructions, bool $conditional): int
    {
        $sum     = 0;
        $enabled = true;

        foreach ($instructions as $match) {
            match ($match[0]) {
                'do()' => $enabled = true,
                "don't()" => $enabled = !$conditional,
                default => $sum += $enabled ? (int) $match[1] * (int) $match[2] : 0,
            };
        }

        return $sum;
    }
}
