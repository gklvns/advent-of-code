<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2024;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class CodeChronicle extends Task
{
    private const int HEIGHT = 7;

    public static function day(): int
    {
        return 25;
    }

    protected static function parse(string $file): array
    {
        $locks = [];
        $keys  = [];

        foreach (array_chunk(array_map(trim(...), File::lines($file)), self::HEIGHT) as $schematic) {
            $pattern = bindec(strtr(implode('', $schematic), '#.', '10'));

            if ($schematic[0] === str_repeat('#', strlen($schematic[0]))) {
                $locks[] = $pattern;
            } else {
                $keys[] = $pattern;
            }
        }

        return [$locks, $keys];
    }

    protected static function partOne(array $schematics): int
    {
        [$locks, $keys] = $schematics;

        $fits = 0;

        foreach ($locks as $lock) {
            foreach ($keys as $key) {
                $fits += ($lock & $key) === 0 ? 1 : 0;
            }
        }

        return $fits;
    }
}
