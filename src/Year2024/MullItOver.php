<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2024;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class MullItOver extends Task
{
    private const string INSTRUCTION = '/mul\((\d{1,3}),(\d{1,3})\)|do\(\)|don\'t\(\)/';

    private static array $instructions = [];

    public static function run(string $file): void
    {
        preg_match_all(self::INSTRUCTION, File::contents($file), $matches, PREG_SET_ORDER);

        self::$instructions = $matches;

        self::sumProducts(false);
        self::sumProducts(true);
    }

    public static function day(): int
    {
        return 3;
    }

    private static function sumProducts(bool $conditional): void
    {
        $sum     = 0;
        $enabled = true;

        foreach (self::$instructions as $match) {
            match ($match[0]) {
                'do()' => $enabled = true,
                "don't()" => $enabled = !$conditional,
                default => $sum += $enabled ? (int) $match[1] * (int) $match[2] : 0,
            };
        }

        self::result($sum);
    }
}
