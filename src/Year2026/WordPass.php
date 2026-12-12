<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2026;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class WordPass extends Task
{
    private const int OFFSET = 100_000_000_000_000;

    public static function run(string $file): void
    {
        preg_match('/Seed: (\w+)\s+Password start: (\d+)\s+Password length: (\d+)/', File::contents($file), $matches);

        [, $seed, $start, $length] = $matches;

        self::result(self::password($seed, (int) $start, (int) $length));
        self::result(self::password($seed, (int) $start + self::OFFSET, (int) $length));
    }

    public static function day(): int
    {
        return 8;
    }

    private static function password(string $seed, int $start, int $length): string
    {
        $password = '';

        for ($position = $start - 1; $position < $start - 1 + $length; $position++) {
            $password .= self::letter($seed, $position);
        }

        return $password;
    }

    private static function letter(string $seed, int $position): string
    {
        $base = strlen($seed);

        while ($position >= $base) {
            $step = max(1, (int) ceil((sqrt(1 + 8 * ($position - $base + 1)) - 1) / 2));

            while ($base + intdiv($step * ($step + 1), 2) <= $position) {
                $step++;
            }

            while ($step > 1 && $base + intdiv($step * ($step - 1), 2) > $position) {
                $step--;
            }

            $offset   = $position - ($base + intdiv($step * ($step - 1), 2));
            $position = 2 * $step - 2 - $offset;
        }

        return $seed[$position];
    }
}
